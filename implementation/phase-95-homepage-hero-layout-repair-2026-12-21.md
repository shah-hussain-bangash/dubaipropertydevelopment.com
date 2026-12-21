# Phase 95 — Homepage hero geometry change and rollback
21 December 2026 | WordPress Elementor homepage, post 25371.

## Published implementation
In the HTML widget “Skyline, headline and investment calculator”, prepend the scoped CSS:
```html
<style>/* Phase 95: reserve the hero cover geometry before scripts run. */
.signature-cover .skyline-scene{container-type:size}
.signature-cover .skyline-scene>.skyline-photo-stage{inset:0}
.signature-cover .skyline-scene>.skyline-photo-stage>img{object-fit:cover;object-position:90% 58%}
@supports (width:1cqw) and (container-type:size){
.signature-cover .skyline-scene>.skyline-photo-stage{width:max(100cqw,200cqh);height:max(50cqw,100cqh);left:calc((100cqw - max(100cqw,200cqh)) * .9);top:calc((100cqh - max(50cqw,100cqh)) * .58);right:auto;bottom:auto}
.signature-cover .skyline-scene>.skyline-photo-stage>img{object-fit:fill}
@media(max-width:800px){.signature-cover .skyline-scene>.skyline-photo-stage{left:calc((100cqw - max(100cqw,200cqh)) * .68);top:calc((100cqh - max(50cqw,100cqh)) * .5)}}
}
@media(max-width:800px){.signature-cover .skyline-scene>.skyline-photo-stage>img{object-position:68% 50%}}
</style>
```
Replace the original scene content:
```html
<div class="skyline-scene" aria-hidden="true"><img src="https://dubaipropertydevelopment.com/wp-content/uploads/2026/12/dubai-waterfront-cinematic.avif" alt="" fetchpriority="high" decoding="async"></div>
```
with:
```html
<div class="skyline-scene" aria-hidden="true"><div class="skyline-photo-stage"><img src="https://dubaipropertydevelopment.com/wp-content/uploads/2026/12/dubai-waterfront-cinematic.avif" width="1774" height="887" alt="" fetchpriority="high" decoding="async"></div></div>
```

In the HTML widget “WhatsApp, market updates and interaction”, change only the setup and cleanup of `mountBuildingLights()`. Original setup:
```js
  const scene=document.querySelector('.skyline-scene'),source=scene?.querySelector('img');
  if(!source)return;
  const stage=document.createElement('div');stage.className='skyline-photo-stage';
  scene.append(stage);stage.append(source);
```
Published setup:
```js
  const scene=document.querySelector('.skyline-scene'),stage=scene?.querySelector('.skyline-photo-stage'),source=stage?.querySelector('img');
  if(!source||!stage)return;
  if(stage.querySelector('.building-light'))return;
```
Original sizing and cleanup:
```js
  function fit(){
    if(!source.naturalWidth)return;
    const w=scene.clientWidth,h=scene.clientHeight,scale=Math.max(w/source.naturalWidth,h/source.naturalHeight);
    const width=source.naturalWidth*scale,height=source.naturalHeight*scale;
    stage.style.width=width+'px';stage.style.height=height+'px';
    stage.style.left=(w-width)*(innerWidth<=800?.68:.9)+'px';
    stage.style.top=(h-height)*(innerWidth<=800?.5:.58)+'px';
  }
  const resize=new ResizeObserver(fit);resize.observe(scene);source.addEventListener('load',fit);fit();
  cleanBuildingLights=()=>{resize.disconnect();source.removeEventListener('load',fit)};
```
Published replacement:
```js
  // Stage geometry is reserved by CSS; no image-load or resize mutation.
  cleanBuildingLights=()=>{stage.querySelectorAll('.building-light,.building-bulbs').forEach(node=>node.remove())};
```

Crop uses verified 2:1 asset dimensions and the prior desktop/mobile alignment. The existing seven building-light clones and polygon definitions were retained. The CSS fallback uses cover sizing, rather than delayed JS sizing. No broad performance plugins or cache configuration changes.

## Rollback
Restore the original scene markup, remove the added scoped style, and restore both original JS snippets in the named widgets together, or restore the immediately preceding Elementor revision. Publish and verify the public URL. Changes must be rolled back as a pair to avoid stage duplication or missing overlays.

This file records exact affected excerpts, not the full proprietary page source. The two widget edits were copied back from the editor and matched the prepared replacement texts before publish.
