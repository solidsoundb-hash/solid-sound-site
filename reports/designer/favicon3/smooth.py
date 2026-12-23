# Сглаживание S из логотипа шапки: плавные кривые на изгибах, острые углы на засечках (поворот > 55°).
import re, math
d = open('header-logo-path.txt').read().strip()
subs = [ [tuple(map(float, p)) for p in re.findall(r'(-?[\d.]+) (-?[\d.]+)', s)] for s in d.split('Z') if s.strip()]
S = subs[2]  # 0 = внешний треугольник, 1 = отверстие, 2 = S
def turn(a, b, c):
    v1 = (b[0]-a[0], b[1]-a[1]); v2 = (c[0]-b[0], c[1]-b[1])
    l1 = math.hypot(*v1) or 1; l2 = math.hypot(*v2) or 1
    return math.degrees(math.acos(max(-1, min(1, (v1[0]*v2[0]+v1[1]*v2[1])/(l1*l2)))))
n = len(S); mid = lambda a, b: ((a[0]+b[0])/2, (a[1]+b[1])/2)
sharp = [turn(S[i-1], S[i], S[(i+1) % n]) > 55 for i in range(n)]
out = []; start = mid(S[-1], S[0]) if not sharp[0] else S[0]
out.append('M%.1f %.1f' % start)
for i in range(n):
    p = S[i]; q = S[(i+1) % n]
    if sharp[i]: out.append('L%.1f %.1f' % p)
    else:
        m = mid(p, q) if not sharp[(i+1) % n] else q
        out.append('Q%.1f %.1f %.1f %.1f' % (p[0], p[1], *m)); continue
    if not sharp[(i+1) % n]: out.append('L%.1f %.1f' % mid(p, q))
out.append('Z')
tri = 'M169 2L169 226L343 114ZM200 60L289 116L200 172Z'
open('logo-smooth.txt', 'w').write(tri + ' ' + ''.join(out))
print(sum(sharp), 'углов из', n)
