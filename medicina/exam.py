#!/usr/bin/env python3
"""Экзамен робота: запускается перед каждым прогоном. Ошибку робота сначала добавить сюда, потом чинить."""
import sys
sys.dont_write_bytecode = True
import bot

J = ["Journal Article"]
GRADES = [  # заголовок, типы, ожидаемая сила
    ("Metastatic colorectal cancer: ESMO Clinical Practice Guideline for diagnosis, treatment and follow-up.", J, 6),
    ("Consensus Molecular Subtypes as Biomarkers of Fluorouracil Maintenance Therapy", J, 1),   # 24.12: принял за рекомендации
    ("Identifies congruent consensus subtypes with prognostic value", J, 1),                    # 24.12: то же
    ("Panitumumab vs Bevacizumab: A Randomized Clinical Trial", ["Clinical Trial, Phase III"], 5),
    ("Study protocol for a randomised phase 3 trial", J, 0),
    ("RETRACTED: something", ["Retracted Publication"], -1),
    ("Fruquintinib versus regorafenib: a matching-adjusted indirect comparison", ["Clinical Trial, Phase III"], 1),  # 27.12: принял за фазу 3
    ("Economic evaluation alongside the PAOLA-1 trial: cost-effectiveness", ["Randomized Controlled Trial"], 1),
    ("A case report of stage IV colon cancer", ["Case Reports"], 0),
]
for t, ty, want in GRADES:
    assert bot.grade(t, ty)[0] == want, (t, bot.grade(t, ty))
assert bot.clean("in &lt;i&gt;RAS&lt;/i&gt; p&lt;0.05") == "in RAS p<0.05"
src = [{"title": "A", "abs": "Median OS was 48.2 months, HR 0.79"}, {"title": "B", "abs": "ORR 60%"}]
ok, bad = bot.checked({"points": [
    {"text": "Медиана 48,2 месяца", "src": [1]},      # верно
    {"text": "Медиана 50 месяцев", "src": [1]},       # выдуманное число
    {"text": "Ответ у 60%", "src": [1]},              # число из другой статьи
    {"text": "Без источника", "src": []},
    {"text": "Несуществующий источник", "src": [7]}]}, src)
assert (len(ok), bad) == (1, 4), (ok, bad)
print("экзамен сдан")
