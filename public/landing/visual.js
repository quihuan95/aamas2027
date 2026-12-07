/* The wave backdrop uses a four-octave field sampled on a two-pixel Bayer grid. */
(() => {
  const assets = new URL("./assets/", document.currentScript.src);
  function program(gl, vertex, fragment) {
    const linked = gl.createProgram();
    for (const [type, source] of [[gl.VERTEX_SHADER,vertex],[gl.FRAGMENT_SHADER,fragment]]) {
      const shader = gl.createShader(type);
      gl.shaderSource(shader, source);
      gl.compileShader(shader);
      if (!gl.getShaderParameter(shader, gl.COMPILE_STATUS)) throw Error(gl.getShaderInfoLog(shader));
      gl.attachShader(linked, shader);
      gl.deleteShader(shader);
    }
    gl.linkProgram(linked);
    if (!gl.getProgramParameter(linked, gl.LINK_STATUS)) throw Error(gl.getProgramInfoLog(linked));
    gl.useProgram(linked);
    return linked;
  }

  function waves() {
    const canvas = document.createElement("canvas");
    canvas.className = "event-waves";
    canvas.setAttribute("aria-hidden","true");
    document.body.prepend(canvas);
    const gl = canvas.getContext("webgl",{alpha:false, antialias:false, depth:false});
    if (!gl) {canvas.style.background=`url("${new URL("visual-wave-fallback.png", assets)}") center / cover`;return;}
    const shader = program(gl,
      "attribute vec2 corner;void main(){gl_Position=vec4(corner,0.,1.);}",
      `precision highp float;
      uniform vec2 extent,mouse;
      uniform float elapsed;
      float perm(float v){return mod((34.*v+1.)*v,289.);}
      vec2 gradient(vec2 cell){
        vec2 i=mod(cell,289.);
        float x=fract(perm(perm(i.x)+i.y)/41.)*2.-1.;
        vec2 g=vec2(x-floor(x+.5),abs(x)-.5);
        return g*(1.79284291400159-.85373472095314*dot(g,g));
      }
      float noise(vec2 p){
        vec2 i=floor(p),t=fract(p),f=t*t*t*(t*(6.*t-15.)+10.);
        float bottom=mix(dot(gradient(i),t),dot(gradient(i+vec2(1,0)),t-vec2(1,0)),f.x);
        float top=mix(dot(gradient(i+vec2(0,1)),t-vec2(0,1)),dot(gradient(i+1.),t-1.),f.x);
        return 2.3*mix(bottom,top,f.y);
      }
      float field(vec2 p){
        float sum=0.,strength=1.;
        for(int i=0;i<4;i++){sum+=strength*abs(noise(p));p*=3.;strength*=.3;}
        return sum;
      }
      float bayer(vec2 p){vec2 bit=mod(floor(p),2.);return 2.*abs(bit.x-bit.y)+bit.y;}
      void main(){
        vec2 pixel=floor(gl_FragCoord.xy/2.);
        vec2 point=(2.*pixel-extent*.5)/extent.y;
        float n=field(point+field(point-.05*elapsed));
        n-=.5*(1.-smoothstep(0.,.3,distance(point,(mouse-extent*.5)/extent.y)));
        float threshold=(16.*bayer(pixel)+4.*bayer(pixel*.5)+bayer(pixel*.25))/64.-.25;
        float gray=floor(clamp(.309804*n+threshold/3.-.2,0.,1.)*3.+.5)/3.;
        gl_FragColor=vec4(vec3(gray>0.?1.055*pow(gray,1./2.4)-.055:0.),1.);
      }`);
    gl.bindBuffer(gl.ARRAY_BUFFER,gl.createBuffer());
    gl.bufferData(gl.ARRAY_BUFFER,new Float32Array([-1,-1,3,-1,-1,3]),gl.STATIC_DRAW);
    const pos = gl.getAttribLocation(shader,"corner");
    gl.vertexAttribPointer(pos,2,gl.FLOAT,false,0,0);
    gl.enableVertexAttribArray(pos);
    const extent = gl.getUniformLocation(shader,"extent");
    const elapsed = gl.getUniformLocation(shader,"elapsed");
    const mouse = gl.getUniformLocation(shader,"mouse");
    let pointer=[0,0], visible=true, last=-100;
    document.addEventListener("pointermove", e=>{pointer=[e.clientX,e.clientY+window.scrollY]},{passive:true});
    new IntersectionObserver(([entry])=>{visible=entry.isIntersecting}).observe(canvas);
    const started=performance.now();
    function frame(now) {
      if(visible && now-last>32){
        last=now;
        if(canvas.width!==canvas.clientWidth||canvas.height!==canvas.clientHeight){
          canvas.width=canvas.clientWidth;canvas.height=canvas.clientHeight;
          gl.viewport(0,0,canvas.width,canvas.height);
        }
        gl.uniform2f(extent,canvas.width,canvas.height);
        gl.uniform1f(elapsed,(now-started)/1000);
        gl.uniform2f(mouse,pointer[0],canvas.height-pointer[1]);
        gl.drawArrays(gl.TRIANGLES,0,3);
      }
      requestAnimationFrame(frame);
    }
    requestAnimationFrame(frame);
  }

  function makeCardRenderer(canvas,model,bytes,textureImage) {
    const gl=canvas.getContext("webgl",{alpha:true,antialias:true,premultipliedAlpha:false});
    if(!gl) {
      const ctx=canvas.getContext("2d");
      return image=>{
        canvas.width=420;canvas.height=662;
        ctx.clearRect(0,0,420,662);
        ctx.strokeStyle="#777";ctx.lineWidth=10;
        ctx.beginPath();ctx.roundRect(186,6,48,103,14);ctx.stroke();
        ctx.drawImage(image,0,0,image.width*.5,image.height*.757,23,107,374,530);
      };
    }
    const shader=program(gl,`
      attribute vec3 vertex,normal; attribute vec2 uv;
      varying vec2 tex; varying vec3 surface;
      void main(){
        tex=uv;surface=normal;
        vec2 position=vec2(vertex.x/.407,(vertex.y-.59)/.642);
        gl_Position=vec4(position,-vertex.z,1.);
      }`,`precision mediump float;
      varying vec3 surface; varying vec2 tex; uniform sampler2D face; uniform bool hardware;
      void main(){
        vec3 n=normalize(surface);
        float reflectivity=pow(abs(dot(n,normalize(vec3(-.7,.5,.4)))),3.);
        vec3 color=hardware ? vec3(.08+.84*reflectivity+.2*abs(n.x)) :
          texture2D(face,tex).rgb*.95+vec3(.035+reflectivity*.12);
        gl_FragColor=vec4(color,1.);
      }`);
    function buffer(index,target) {
      const accessor=model.accessors[index], view=model.bufferViews[accessor.bufferView];
      const buf=gl.createBuffer();
      gl.bindBuffer(target,buf);
      gl.bufferData(target,bytes.subarray(view.byteOffset||0,(view.byteOffset||0)+view.byteLength),gl.STATIC_DRAW);
      return {buf,count:accessor.count,type:accessor.componentType};
    }
    const meshes=model.meshes.map(mesh=>{
      const p=mesh.primitives[0];
      return {attributes:[p.attributes.POSITION,p.attributes.NORMAL,p.attributes.TEXCOORD_0].map(i=>buffer(i,gl.ARRAY_BUFFER)),indices:buffer(p.indices,gl.ELEMENT_ARRAY_BUFFER)};
    });
    const attrs=["vertex","normal","uv"].map(n=>gl.getAttribLocation(shader,n));
    const hardware=gl.getUniformLocation(shader,"hardware");
    gl.enable(gl.DEPTH_TEST);
    gl.bindTexture(gl.TEXTURE_2D,gl.createTexture());
    gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_MIN_FILTER,gl.LINEAR);
    gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_MAG_FILTER,gl.LINEAR);
    gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_WRAP_S,gl.CLAMP_TO_EDGE);
    gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_WRAP_T,gl.CLAMP_TO_EDGE);
    let current=textureImage;
    function paint(image=current){
      current=image;
      const ratio=Math.min(2,devicePixelRatio);
      canvas.width=Math.max(1,Math.round(canvas.clientWidth*ratio));
      canvas.height=Math.max(1,Math.round(canvas.clientHeight*ratio));
      gl.viewport(0,0,canvas.width,canvas.height);
      gl.clear(gl.COLOR_BUFFER_BIT|gl.DEPTH_BUFFER_BIT);
      gl.texImage2D(gl.TEXTURE_2D,0,gl.RGBA,gl.RGBA,gl.UNSIGNED_BYTE,image);
      meshes.forEach((mesh,i)=>{
        mesh.attributes.forEach(({buf},j)=>{
          gl.bindBuffer(gl.ARRAY_BUFFER,buf);gl.enableVertexAttribArray(attrs[j]);
          gl.vertexAttribPointer(attrs[j],j===2?2:3,gl.FLOAT,false,0,0);
        });
        gl.uniform1i(hardware,i>0);gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER,mesh.indices.buf);
        gl.drawElements(gl.TRIANGLES,mesh.indices.count,mesh.indices.type,0);
      });
    }
    new ResizeObserver(()=>paint()).observe(canvas);
    return paint;
  }

  function imageFrom(url){
    const image=new Image();image.src=url;
    return image.decode().then(()=>image);
  }

  function swing(pendant,strap,host) {
    let x=.24,y=-.58,vx=-.07,vy=0,angle=20,turn=0,drag=null,frame=0,last=0;
    function update(now) {
      const tick=Math.min(2,(now-last)/16.67)||1;
      last=now;
      if(!drag){
        vx=(vx-x*.012*tick)*Math.pow(.96,tick);vy=(vy-y*.02*tick)*Math.pow(.91,tick);
        x+=vx*tick;y+=vy*tick;turn*=Math.pow(.955,tick);
      }
      const height=host.clientHeight;
      angle+=(x*-75-angle)*Math.min(1,.14*tick);
      const length=Math.hypot(.48+y,x);
      const tilt=-Math.atan2(x,.48+y)*180/Math.PI;
      strap.style.transform=`translate(${x*height}px,${y*height}px) rotate(${tilt}deg) scaleY(${length/.48})`;
      pendant.style.transform=`translate(${x*height}px,${y*height}px) perspective(900px) rotateZ(${angle}deg) rotateY(${turn}deg)`;
      if(drag||Math.abs(x)+Math.abs(y)+Math.abs(vx)+Math.abs(vy)+Math.abs(turn)+Math.abs(angle)>.0003)frame=requestAnimationFrame(update);
      else frame=0;
    }
    function wake(){if(!frame){last=performance.now();frame=requestAnimationFrame(update)}}
    pendant.addEventListener("pointerdown",e=>{
      pendant.setPointerCapture(e.pointerId);drag={x:e.clientX,y:e.clientY,fromX:x,fromY:y};wake();
    });
    pendant.addEventListener("pointermove",e=>{
      if(!drag)return;
      const next=Math.max(-.6,Math.min(.6,drag.fromX+(e.clientX-drag.x)/host.clientHeight));
      turn=Math.max(-66,Math.min(66,(next-x)*1200));vx=(next-x)*.55;x=next;
      const lift=drag.fromY+(e.clientY-drag.y)/host.clientHeight;
      vy=(lift-y)*.55;y=Math.max(-.36,Math.min(.23,lift));
    });
    pendant.addEventListener("lostpointercapture",()=>{drag=null;wake()});
    wake();
  }
  function buildEditor(host, updateTexture) {
    const editor=document.createElement("form");
    editor.className="badge-editor";
    const icons={
      export:'<path d="M12 3v12m-5-5 5 5 5-5M4 16v4h16v-4"/>',
      copy:'<path d="m10 13 4-4M9 15l-2 2a3.5 3.5 0 0 1-5-5l4-4a3.5 3.5 0 0 1 5 0m2 1 2-2a3.5 3.5 0 0 1 5 5l-4 4a3.5 3.5 0 0 1-5 0"/>',
      x:'<path d="M4 3h4l12 18h-4L4 3Zm15 0L5 21"/>',
      linkedin:'<path fill="currentColor" stroke="none" d="M3 8h4v13H3zm2-6a2.25 2.25 0 1 1 0 4.5A2.25 2.25 0 0 1 5 2Zm4 6h4v2c.8-1.5 2.2-2.3 4-2.3 3 0 4.5 1.9 4.5 5.3v8h-4v-7c0-1.9-.6-2.8-2-2.8S13 12.4 13 14v7H9Z"/>'
    };
    const iconButton=(action,label)=>`<button type="button" class="badge-icon" data-action="${action}" aria-label="${label}" title="${label}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${icons[action]}</svg></button>`;
    editor.innerHTML=`
      <div class="badge-head"><label class="badge-label" for="userName">Personalize your card</label>
        <div class="badge-swatches"><input type="radio" name="cardVariant" aria-label="Dark card" value="dark" checked><input type="radio" name="cardVariant" aria-label="Light card" value="light"></div>
      </div>
      <div class="badge-row"><div class="badge-name"><input id="userName" name="userName" type="text" maxlength="20" placeholder="Enter your name"><output>0/20</output></div>
        <button class="badge-apply" disabled>Apply</button>${iconButton("export","Export as PNG")}
      </div>
      <p class="badge-alert" hidden>Character limit reached</p>
      <div class="badge-share" hidden><span>Share:</span>${iconButton("x","Share on X")}${iconButton("linkedin","Share on LinkedIn")}${iconButton("copy","Copy link")}</div>`;
    host.after(editor);
    const name=editor.elements.userName;
    const variant=editor.elements.cardVariant;
    const apply=editor.querySelector(".badge-apply");
    let savedName="",savedVariant="dark",revision=0;
    const pictures=new Map();
    function reflect(){
      apply.disabled=name.value===savedName && variant.value===savedVariant;
      const count=editor.querySelector("output"),length=name.value.length;
      count.value=length+"/20";
      count.style.color=length===20?"#ef4444":length>=15?"#f59e0b":"";
      editor.querySelector(".badge-alert").hidden=length<20;
      editor.querySelector(".badge-share").hidden=!savedName;
    }
    async function face(text,style) {
      if(!pictures.has(style))pictures.set(style,imageFrom(new URL("visual-card-"+style+".png",assets)));
      const picture=await pictures.get(style);
      const out=document.createElement("canvas");out.width=out.height=1376;
      const ctx=out.getContext("2d");ctx.drawImage(picture,0,0,1376,1376);
      ctx.textBaseline="middle";ctx.textAlign="right";ctx.font='48px "Geist Mono", monospace';
      ctx.fillStyle=style==="dark"?"#fff":"#000";
      ctx.fillText((text||"YOUR NAME").toUpperCase(),633,976);
      ctx.fillText("NEW YORK",633,150);ctx.fillStyle="#878787";ctx.fillText("05.02.2026",633,206);
      return out;
    }
    editor.addEventListener("input",reflect);
    editor.addEventListener("submit",async e=>{
      e.preventDefault();if(apply.disabled)return;
      const ticket=++revision;
      savedName=name.value;savedVariant=variant.value;reflect();
      const image=await face(savedName,savedVariant);
      if(ticket===revision)updateTexture(image);
    });
    editor.addEventListener("click",async e=>{
      const button=e.target.closest("[data-action]");if(!button)return;
      const action=button.dataset.action;
      if(action==="export"){
        const texture=await face(name.value,variant.value);
        const out=document.createElement("canvas");out.width=1376;out.height=1042;
        out.getContext("2d").drawImage(texture,0,0);
        const link=document.createElement("a");link.download="v0-guadalajara-"+(name.value||"card")+".png";link.href=out.toDataURL();link.click();
        return;
      }
      const data=new TextEncoder().encode("v0gdl:"+savedVariant+":"+savedName);
      const token=btoa(String.fromCharCode(...data)).replaceAll("+","-").replaceAll("/","_").replace(/=+$/,"");
      const url="https://v0-irl-landing-template-is.vercel.app/lanyard?u="+token;
      if(action==="copy"){
        await navigator.clipboard.writeText(url);
        button.textContent="✓";button.title="Copied!";
        setTimeout(()=>{button.innerHTML=original;button.title="Copy link"},2000);
      }else{
        const dest=new URL(action==="x"?"https://twitter.com/intent/tweet":"https://www.linkedin.com/sharing/share-offsite/");
        dest.searchParams.set("url",url);
        if(action==="x")dest.searchParams.set("text","I'll be at @v0 Prompt to Production New York City! Check out my personalized lanyard");
        window.open(dest,"_blank","noopener,noreferrer");
      }
    });
  }
  async function badge(){
    const host=document.getElementById("hero-visual");if(!host)return;
    const stage=document.createElement("div");stage.className="badge-stage";
    stage.innerHTML='<div class="badge-strap"></div><div class="badge-pendant"><canvas role="img" aria-label="Draggable v0 event lanyard"></canvas></div>';
    host.append(stage);
    const pendant=stage.querySelector(".badge-pendant");
    const response=await fetch(new URL("visual-card.glb",assets));
    if(!response.ok)throw Error("Unable to load card model");
    const data=await response.arrayBuffer(),jsonLength=new DataView(data).getUint32(12,true);
    const model=JSON.parse(new TextDecoder().decode(new Uint8Array(data,20,jsonLength)));
    const bytes=new Uint8Array(data,28+jsonLength);
    const embedded=model.bufferViews[model.images[0].bufferView];
    const url=URL.createObjectURL(new Blob([bytes.subarray(embedded.byteOffset,embedded.byteOffset+embedded.byteLength)],{type:"image/png"}));
    const image=await imageFrom(url);
    URL.revokeObjectURL(url);
    const paint=makeCardRenderer(pendant.querySelector("canvas"),model,bytes,image);
    paint(image);swing(pendant,stage.querySelector(".badge-strap"),host);buildEditor(host,paint);
  }
  waves();
  badge().catch(console.error);
})();
