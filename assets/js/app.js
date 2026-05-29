(() => {
  const storageKey = "control_theme";
  const html = document.documentElement;

  function setTheme(theme) {
    html.setAttribute("data-bs-theme", theme);
    localStorage.setItem(storageKey, theme);
    const icon = document.querySelector("#toggleThemeBtn i");
    if (icon) {
      icon.className = theme === "dark" ? "fa-solid fa-sun" : "fa-solid fa-moon";
    }
  }

  const saved = localStorage.getItem(storageKey);
  if (saved === "dark" || saved === "light") {
    setTheme(saved);
  }

  document.addEventListener("click", (e) => {
    const btn = e.target.closest("#toggleThemeBtn");
    if (!btn) return;
    const current = html.getAttribute("data-bs-theme") || "light";
    setTheme(current === "dark" ? "light" : "dark");
  });

  window.App = window.App || {};
  window.App.loader = {
    show() {
      document.getElementById("appLoader")?.classList.remove("d-none");
    },
    hide() {
      document.getElementById("appLoader")?.classList.add("d-none");
    },
  };

  window.App.toast = function (icon, title) {
    return Swal.fire({
      toast: true,
      position: "top-end",
      icon,
      title,
      showConfirmButton: false,
      timer: 2200,
      timerProgressBar: true,
    });
  };

  window.App.confirm = async function ({ title, text, confirmText = "Sí, continuar" }) {
    const res = await Swal.fire({
      title,
      text,
      icon: "warning",
      showCancelButton: true,
      confirmButtonText: confirmText,
      cancelButtonText: "Cancelar",
      reverseButtons: true,
    });
    return res.isConfirmed;
  };

  const LETTERS_ONLY_RE = /[^A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s]/g;

  function applyLettersOnly(input) {
    if (!input || input.tagName !== "INPUT") return;

    const raw = String(input.value ?? "");
    let value = raw.replace(LETTERS_ONLY_RE, "");
    value = value.replace(/\s+/g, " ").trimStart();

    const max = Number.parseInt(input.getAttribute("maxlength") || "", 10);
    if (Number.isFinite(max) && max > 0 && value.length > max) {
      value = value.slice(0, max);
    }

    if (value !== raw) {
      input.value = value;
      try {
        input.setSelectionRange(value.length, value.length);
      } catch {
        // ignore
      }
    }
  }

  function bindInputRestrictions(root = document) {
    root.querySelectorAll("input[data-letters-only]").forEach((input) => {
      input.addEventListener("input", () => applyLettersOnly(input));
      input.addEventListener("blur", () => {
        input.value = String(input.value ?? "").trim();
      });
      applyLettersOnly(input);
    });
  }

  bindInputRestrictions();

  function setInputTypeSafely(input, type) {
    if (!input) return null;

    try {
      input.type = type;
      if (input.type === type) return input;
    } catch {
      // ignore
    }

    const parent = input.parentElement;
    if (!parent) return input;

    const replacement = input.cloneNode(true);
    replacement.type = type;
    replacement.value = input.value || "";

    parent.replaceChild(replacement, input);
    return replacement;
  }

  function togglePassword(btn) {
    const group = btn.closest(".input-group") || btn.parentElement;
    const inputEl = group?.querySelector("input");
    if (!inputEl) return;

    const wasFocused = document.activeElement === inputEl;
    const selStart = inputEl.selectionStart;
    const selEnd = inputEl.selectionEnd;

    const isShowing = inputEl.type === "text";
    const nextType = isShowing ? "password" : "text";
    const input = setInputTypeSafely(inputEl, nextType) || inputEl;

    const icon = btn.querySelector("i");
    if (icon) {
      icon.className = isShowing ? "fa-solid fa-eye" : "fa-solid fa-eye-slash";
    }

    const label = isShowing ? "Mostrar contraseña" : "Ocultar contraseña";
    btn.setAttribute("aria-label", label);
    btn.setAttribute("title", label);

    if (wasFocused) {
      try {
        input.focus({ preventScroll: true });
        if (typeof selStart === "number" && typeof selEnd === "number") {
          input.setSelectionRange(selStart, selEnd);
        }
      } catch {
        // ignore
      }
    }
  }

  document.addEventListener("click", (e) => {
    const btn = e.target.closest("[data-password-toggle]");
    if (!btn) return;
    e.preventDefault();
    togglePassword(btn);
  });
})();
