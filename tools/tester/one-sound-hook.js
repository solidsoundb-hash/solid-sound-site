// injected before page scripts: count everything that is actually sounding
(()=>{const M=new Set();window.__M=M;const op=HTMLMediaElement.prototype.play;
HTMLMediaElement.prototype.play=function(){M.add(this);return op.apply(this,arguments)};
const W=new Set();window.__W=W;const P=window.AudioScheduledSourceNode&&AudioScheduledSourceNode.prototype;
if(P){const s=P.start,t=P.stop;P.start=function(){W.add(this);this.addEventListener('ended',()=>W.delete(this));return s.apply(this,arguments)};P.stop=function(){W.delete(this);return t.apply(this,arguments)}}
window.__playing=()=>{const m=[...M,...document.querySelectorAll('audio,video')].filter((x,i,a)=>a.indexOf(x)===i&&!x.paused&&!x.ended&&x.currentTime>0&&!x.muted&&x.volume>0);
 return {media:m.length,src:m.map(x=>(x.currentSrc||'').split('/').pop().slice(0,30)),webaudio:W.size}}})();
