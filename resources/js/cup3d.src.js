/* Cup boba 3D (Three.js). File ini sumbernya; yang dipakai browser adalah public/js/cup3d.js.
   Cara membangun ulang ada di README bagian "Mengubah cup 3D". */
import { WebGLRenderer, Scene, PerspectiveCamera, Group, Mesh, LatheGeometry, Vector2, MeshStandardMaterial, MeshPhysicalMaterial, SphereGeometry, InstancedMesh, Object3D, CylinderGeometry, TorusGeometry, BoxGeometry, Color, DirectionalLight, HemisphereLight, PMREMGenerator, Float32BufferAttribute, DoubleSide, ACESFilmicToneMapping, MathUtils } from 'three';
import { RoomEnvironment } from 'three/examples/jsm/environments/RoomEnvironment.js';

const diam = matchMedia('(prefers-reduced-motion: reduce)').matches;
const R0 = .78, R1 = 1.12, H = 2.9;                       // jari-jari bawah, atas, tinggi cup
const jari = y => MathUtils.lerp(R0, R1, y / H);

function pasang(wadah) {
  let gl;
  try { gl = new WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'low-power' }); } catch { return; } // tetap pakai gambar cadangan
  gl.setPixelRatio(Math.min(devicePixelRatio, 1.75)); gl.toneMapping = ACESFilmicToneMapping; gl.toneMappingExposure = 1.02;
  const s = new Scene(), kamera = new PerspectiveCamera(30, 1, .1, 50);
  const pm = new PMREMGenerator(gl); s.environment = pm.fromScene(new RoomEnvironment(), .04).texture; s.environmentIntensity = .55;
  s.add(new HemisphereLight('#fff6ee', '#e7b592', 1.1));
  const l = new DirectionalLight('#fff', 2.1); l.position.set(-3, 5, 5); s.add(l);

  const cup = new Group(); s.add(cup); cup.rotation.z = -.1; const dalam = new Group(); dalam.position.y = -H / 2 - .15; cup.add(dalam);
  const lathe = (p, n = 72) => new LatheGeometry(p.map(([x, y]) => new Vector2(x, y)), n);

  // Isi minuman: warnanya gradasi dari susu di atas ke rasa di bawah.
  const isi = 2.42, titik = [[0, .05]]; for (let i = 0; i <= 24; i++) { const y = .05 + (isi - .05) * i / 24; titik.push([jari(y) - .05, y]); } titik.push([0, isi]);
  const gIsi = lathe(titik), mIsi = new MeshPhysicalMaterial({ vertexColors: true, roughness: .42, clearcoat: .6, clearcoatRoughness: .25 });
  const minuman = new Mesh(gIsi, mIsi); dalam.add(minuman);
  const pos = gIsi.attributes.position, warna = new Float32Array(pos.count * 3), susu = new Color('#FFF1E2');
  function cat(c) { const a = new Color(c), t = new Color(); for (let i = 0; i < pos.count; i++) { const k = MathUtils.smoothstep(pos.getY(i) / isi + Math.sin(Math.atan2(pos.getX(i), pos.getZ(i)) * 3) * .045, .42, 1); t.copy(a).lerp(susu, k * .62).toArray(warna, i * 3); } gIsi.setAttribute('color', new Float32BufferAttribute(warna, 3)); }
  cat(wadah.dataset.cup3d || '#C08552');

  const kaca = new MeshPhysicalMaterial({ color: '#fff', transparent: true, opacity: .17, roughness: .06, clearcoat: 1, side: DoubleSide, depthWrite: false, envMapIntensity: 1.9 });
  dalam.add(new Mesh(lathe([[0, 0], [R0 - .03, 0], [R0, .04], [R1, H]]), kaca));
  const tepi = new Mesh(new TorusGeometry(R1, .042, 14, 80), new MeshStandardMaterial({ color: '#fffaf6', roughness: .3 })); tepi.rotation.x = Math.PI / 2; tepi.position.y = H; dalam.add(tepi);

  // Boba menempel di dinding bawah cup supaya terlihat jelas.
  const mBoba = new MeshPhysicalMaterial({ color: '#2b120b', roughness: .2, clearcoat: 1, clearcoatRoughness: .12 }), gBoba = new SphereGeometry(.125, 22, 16), o = new Object3D(), letak = [];
  for (let b = 0; b < 4; b++) { const y = .15 + b * .2, r = jari(y) - .115, n = 19 - b; for (let i = 0; i < n; i++) { if (b === 3 && i % 2) continue; const a = (i + (b % 2) / 2) / n * Math.PI * 2; letak.push([Math.cos(a) * r, y + Math.sin(i * 5.1 + b) * .035, Math.sin(a) * r]); } }
  const boba = new InstancedMesh(gBoba, mBoba, letak.length); letak.forEach((p, i) => { o.position.set(...p); o.updateMatrix(); boba.setMatrixAt(i, o.matrix); }); dalam.add(boba);

  const es = new MeshPhysicalMaterial({ color: '#fffdfa', transparent: true, opacity: .72, roughness: .12, clearcoat: 1 });
  [[-.42, .2, .3], [.38, .16, .36], [.02, .24, -.32], [-.5, .12, -.3], [.55, .1, -.2]].forEach(([x, y, z], i) => { const k = new Mesh(new BoxGeometry(.4, .34, .4), es); k.position.set(x, isi + y - .06, z); k.rotation.set(i * .7, i * 1.3, i * .4); dalam.add(k); });
  const sedotan = new Mesh(new CylinderGeometry(.105, .105, 2.5, 28, 1, true), new MeshStandardMaterial({ color: '#EE6A22', roughness: .34, side: DoubleSide })); sedotan.position.set(.3, isi + .42, -.06); sedotan.rotation.z = -.2; dalam.add(sedotan);

  const apung = [[-1.75, .85, .4, .16], [1.75, 1.0, -.2, .14], [1.85, -.75, .4, .22], [-1.6, -1.05, .5, .15], [-1.45, 1.75, -.5, .1], [1.3, -1.75, .6, .1]].map(([x, y, z, r], i) => { const m = new Mesh(new SphereGeometry(r, 26, 18), mBoba); m.position.set(x, y, z); m.userData = { y, i }; s.add(m); return m; });

  let tx = 0, ty = 0, target = null, tampil = true, jalan = 0, dari, mulai;
  function ukur() { const w = wadah.clientWidth, h = wadah.clientHeight; if (!w || !h) return; gl.setSize(w, h); kamera.aspect = w / h; const perlu = Math.max(5.1 / 2 / Math.tan(MathUtils.degToRad(15)), 4.3 / 2 / Math.tan(MathUtils.degToRad(15)) / kamera.aspect); kamera.position.set(0, 1.15, perlu); kamera.lookAt(0, .34, 0); kamera.updateProjectionMatrix(); lukis(0); }
  function lukis(t) {
    dalam.rotation.y += ((t * .35 + tx * .9) - dalam.rotation.y) * (diam ? 1 : .07);
    cup.rotation.x += (ty * .22 - cup.rotation.x) * .07; cup.position.y = diam ? 0 : Math.sin(t * 1.1) * .05;
    if (!diam) apung.forEach(m => m.position.y = m.userData.y + Math.sin(t * .9 + m.userData.i * 1.7) * .13);
    if (target) { const k = diam ? 1 : Math.min(1, (performance.now() - mulai) / 450); cat('#' + dari.clone().lerp(target, k).getHexString()); if (k === 1) { dari = target; target = null; } }
    gl.render(s, kamera);
  }
  const putar = ms => { jalan = 0; lukis(ms / 1000); nyala(); };
  const nyala = () => { if (!diam && tampil && !document.hidden && !jalan) jalan = requestAnimationFrame(putar); };
  dari = new Color(wadah.dataset.cup3d || '#C08552');
  wadah.addEventListener('warna', e => { dari = target ?? dari; target = new Color(e.detail); mulai = performance.now(); if (diam) lukis(0); });
  if (!diam) addEventListener('pointermove', e => { tx = (e.clientX / innerWidth - .5) * 2; ty = (e.clientY / innerHeight - .5) * 2; }, { passive: true });
  new IntersectionObserver(([e]) => { tampil = e.isIntersecting; nyala(); }).observe(wadah);
  document.addEventListener('visibilitychange', nyala);
  gl.domElement.addEventListener('webglcontextlost', () => { tampil = false; gl.domElement.remove(); cadangan?.removeAttribute('hidden'); });
  const cadangan = wadah.querySelector('.cadangan');
  new ResizeObserver(ukur).observe(wadah); ukur();
  gl.domElement.setAttribute('aria-hidden', 'true'); wadah.append(gl.domElement); cadangan?.setAttribute('hidden', ''); nyala();
}
document.querySelectorAll('[data-cup3d]').forEach(pasang);
