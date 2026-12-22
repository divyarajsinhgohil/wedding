/* Cloth: draws a bandhani dot motif on a canvas.
   Every dot is a "knot" with an openness from 0 (still tied) to about 1.3 (pulled open).
   Changing the target openness animates the dots; nothing runs when they are at rest. */
(() => {
  const NS = 'http://www.w3.org/2000/svg';
  const calm = matchMedia('(prefers-reduced-motion: reduce)');
  const INK = {
    red:    { w: '#ffffff', y: '#ffc42e', g: '#a4dc7f', eye: '#8c0f22' },
    haldi:  { w: '#a30f26', y: '#a30f26', g: '#1f6b3a', eye: '#ffd257' }
  };

  /* Turn SVG paths into evenly spaced dots. */
  function sampleMotif(motif, gap = 3.3) {
    const dots = [];
    const path = document.createElementNS(NS, 'path');
    for (const [colour, d] of motif) {
      for (const part of d.split(/(?=M)/)) {
        path.setAttribute('d', part);
        const length = path.getTotalLength();
        const closed = part.includes('Z');
        const n = Math.max(1, Math.round(length / gap));
        const count = closed || length < 0.1 ? n : n + 1;
        for (let i = 0; i < count; i++) {
          const p = path.getPointAtLength(length * i / n);
          dots.push({ x: p.x, y: p.y, c: colour });
        }
      }
    }
    return { dots, w: 100, h: 100, r: 1.42 };
  }

  /* Turn lettering into dots on a staggered grid. */
  async function sampleText(text, font, gap = 7) {
    await document.fonts.load(font, text);
    const cv = document.createElement('canvas');
    const cx = cv.getContext('2d', { willReadFrequently: true });
    cx.font = font;
    const m = cx.measureText(text);
    const pad = 12;
    cv.width = Math.ceil(m.actualBoundingBoxRight + m.actualBoundingBoxLeft) + pad * 2;
    cv.height = Math.ceil(m.actualBoundingBoxAscent + m.actualBoundingBoxDescent) + pad * 2;
    cx.font = font;
    cx.fillText(text, pad + m.actualBoundingBoxLeft, pad + m.actualBoundingBoxAscent);
    const px = cx.getImageData(0, 0, cv.width, cv.height).data;
    const dots = [];
    let row = 0;
    for (let y = gap / 2; y < cv.height; y += gap * 0.88, row++) {
      for (let x = (row % 2 ? gap : gap / 2); x < cv.width; x += gap) {
        if (px[((y | 0) * cv.width + (x | 0)) * 4 + 3] > 110) {
          dots.push({ x, y, c: (row * 7 + (x / gap | 0) * 3) % 11 === 0 ? 'y' : 'w' });
        }
      }
    }
    return { dots, w: cv.width, h: cv.height, r: gap * 0.43 };
  }

  /* Place several motifs side by side in one long strip. */
  function joinMotifs(list, step = 100) {
    const dots = [];
    list.forEach((s, i) => s.dots.forEach(d => dots.push({ ...d, x: d.x + i * step })));
    return { dots, w: list.length * step, h: 100, r: 1.42 };
  }

  class Cloth {
    constructor(canvas, sheet, { open = 1, start = open, ink = 'red', tug = false } = {}) {
      this.cv = canvas;
      this.cx = canvas.getContext('2d');
      this.sheet = sheet;
      this.ink = ink;
      this.rest = open;
      this.pointer = null;
      this.dots = sheet.dots.map(d => ({ ...d, now: start, to: start, at: 0 }));
      new ResizeObserver(() => this.fit()).observe(canvas);
      this.fit();
      if (start !== open) this.setOpen(open);
      if (tug && !calm.matches && matchMedia('(hover: hover)').matches) this.listen();
    }

    fit() {
      const box = this.cv.getBoundingClientRect();
      if (!box.width || !box.height) return;
      const dpr = Math.min(devicePixelRatio || 1, 2);
      this.cv.width = box.width * dpr;
      this.cv.height = box.height * dpr;
      this.scale = Math.min(box.width / this.sheet.w, box.height / this.sheet.h);
      this.ox = (box.width - this.sheet.w * this.scale) / 2;
      this.oy = (box.height - this.sheet.h * this.scale) / 2;
      this.dpr = dpr;
      this.draw();
    }

    /* Pull the knots open (or let them close) outward from one point. */
    setOpen(value, { from = [this.sheet.w / 2, this.sheet.h / 2], spread = 420 } = {}) {
      this.rest = value;
      const reach = Math.hypot(this.sheet.w, this.sheet.h) / 2;
      const t = performance.now();
      for (const d of this.dots) {
        d.to = value;
        d.at = t + Math.hypot(d.x - from[0], d.y - from[1]) / reach * spread;
        if (calm.matches) d.now = value;
      }
      calm.matches ? this.draw() : this.run();
    }

    setInk(name) { this.ink = name; this.draw(); }

    listen() {
      this.cv.addEventListener('pointermove', e => {
        const b = this.cv.getBoundingClientRect();
        const x = (e.clientX - b.left - this.ox) / this.scale;
        const y = (e.clientY - b.top - this.oy) / this.scale;
        const reach = 24;
        for (const d of this.dots) {
          const near = Math.max(0, 1 - Math.hypot(d.x - x, d.y - y) / reach);
          d.to = this.rest + near * 0.75;
        }
        this.run();
      });
      this.cv.addEventListener('pointerleave', () => { for (const d of this.dots) d.to = this.rest; this.run(); });
    }

    run() {
      if (this.raf) return;
      const step = t => {
        let moving = false;
        for (const d of this.dots) {
          const gap = d.to - d.now;
          if (Math.abs(gap) < 0.004) { d.now = d.to; continue; }
          moving = true;
          if (t >= d.at) d.now += gap * 0.14;
        }
        this.draw();
        this.raf = moving ? requestAnimationFrame(step) : 0;
      };
      this.raf = requestAnimationFrame(step);
    }

    draw() {
      const { cx, scale: s, sheet } = this;
      if (!s) return;
      const ink = INK[this.ink];
      cx.setTransform(this.dpr, 0, 0, this.dpr, 0, 0);
      cx.clearRect(0, 0, this.cv.width, this.cv.height);
      cx.translate(this.ox, this.oy);
      const base = Math.max(sheet.r * s * 1.06, 1.3);
      for (const key of ['w', 'y', 'g']) {
        cx.fillStyle = ink[key];
        cx.beginPath();
        for (const d of this.dots) if (d.c === key) this.dot(d, base * d.now);
        cx.fill();
      }
      if (base < 1.7) return;   // too small for the dark centre to read
      cx.fillStyle = ink.eye;
      cx.beginPath();
      for (const d of this.dots) if (d.now > 0.9) this.dot(d, base * 0.32 * d.now);
      cx.fill();
    }

    dot(d, r) {
      const x = d.x * this.scale, y = d.y * this.scale;
      this.cx.moveTo(x + r, y);
      this.cx.arc(x, y, r, 0, 6.2832);
    }
  }

  window.Bandhani = { Cloth, sampleMotif, sampleText, joinMotifs };
})();
