(() => {
  if (typeof QRCode === "undefined") return;

  function renderQr(el, text, size = 160) {
    el.innerHTML = "";
    // QRCode.js agrega canvas o img dentro del contenedor
    // eslint-disable-next-line no-new
    new QRCode(el, {
      text,
      width: size,
      height: size,
      colorDark: "#0f172a",
      colorLight: "#ffffff",
      correctLevel: QRCode.CorrectLevel.M,
    });
  }

  function downloadQr(container, filename) {
    const canvas = container.querySelector("canvas");
    const img = container.querySelector("img");
    const dataUrl = canvas ? canvas.toDataURL("image/png") : img ? img.src : null;
    if (!dataUrl) return;

    const a = document.createElement("a");
    a.href = dataUrl;
    a.download = filename;
    document.body.appendChild(a);
    a.click();
    a.remove();
  }

  document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("[data-qr-text]").forEach((el) => {
      const text = el.getAttribute("data-qr-text");
      const size = parseInt(el.getAttribute("data-qr-size") || "160", 10);
      if (text) renderQr(el, text, Number.isNaN(size) ? 160 : size);
    });

    document.addEventListener("click", (e) => {
      const btn = e.target.closest("[data-qr-download]");
      if (!btn) return;
      const targetId = btn.getAttribute("data-qr-download");
      const container = document.getElementById(targetId);
      if (!container) return;
      const filename = btn.getAttribute("data-qr-filename") || "qr.png";
      downloadQr(container, filename);
    });
  });
})();
