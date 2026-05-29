(() => {
  const readerEl = document.getElementById("qr-reader");
  if (!readerEl || typeof Html5QrcodeScanner === "undefined") return;

  let busy = false;
  const endpoint = (() => {
    const src = document.currentScript && document.currentScript.src;
    if (src) return new URL("../../api/attendance_register.php", src).toString();

    const scripts = document.getElementsByTagName("script");
    for (const s of scripts) {
      if (s && s.src && s.src.includes("/assets/js/qr-scan.js")) {
        return new URL("../../api/attendance_register.php", s.src).toString();
      }
    }

    return "api/attendance_register.php";
  })();

  async function registerAttendance(decodedText) {
    if (busy) return;
    busy = true;
    window.App?.loader?.show();

    try {
      const res = await fetch(endpoint, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ qr: decodedText }),
      });
      const data = await res.json().catch(() => ({}));

      if (!res.ok || !data.ok) {
        await Swal.fire({
          icon: "error",
          title: "No se pudo registrar",
          text: data.message || "Intenta nuevamente.",
        });
      } else {
        await Swal.fire({
          icon: "success",
          title: "Asistencia registrada",
          html: data.message || "Presente",
          timer: 2200,
          showConfirmButton: false,
        });
      }
    } catch (e) {
      await Swal.fire({
        icon: "error",
        title: "Error de conexión",
        text: "No se pudo comunicar con el servidor.",
      });
    } finally {
      window.App?.loader?.hide();
      busy = false;
    }
  }

  const scanner = new Html5QrcodeScanner(
    "qr-reader",
    { fps: 10, qrbox: { width: 250, height: 250 } },
    false
  );

  scanner.render(
    (decodedText) => registerAttendance(decodedText),
    () => {}
  );
})();
