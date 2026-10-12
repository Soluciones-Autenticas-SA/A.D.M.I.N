document.addEventListener("DOMContentLoaded", () => {
  const today = new Date();
  today.setHours(0, 0, 0, 0);

  function parseVisibleDate(value) {
    const parts = /^([0-9]{2})\/([0-9]{2})\/([0-9]{4})$/.exec(value);
    if (!parts) return null;

    const [, day, month, year] = parts;
    const date = new Date(Number(year), Number(month) - 1, Number(day), 12);
    if (
      date.getFullYear() !== Number(year) ||
      date.getMonth() !== Number(month) - 1 ||
      date.getDate() !== Number(day)
    ) {
      return null;
    }

    return date;
  }

  function formatDatabaseDate(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, "0");
    const day = String(date.getDate()).padStart(2, "0");
    return `${year}/${month}/${day}`;
  }

  function formatVisibleDate(date) {
    const day = String(date.getDate()).padStart(2, "0");
    const month = String(date.getMonth() + 1).padStart(2, "0");
    return `${day}/${month}/${date.getFullYear()}`;
  }

  function sameDate(first, second) {
    return (
      first &&
      second &&
      first.getFullYear() === second.getFullYear() &&
      first.getMonth() === second.getMonth() &&
      first.getDate() === second.getDate()
    );
  }

  document.querySelectorAll("[data-date-picker]").forEach((picker) => {
    const input = picker.querySelector("[data-date-input]");
    const hiddenInput = document.getElementById(picker.dataset.datePicker);
    const toggle = picker.querySelector("[data-date-picker-toggle]");
    const popover = picker.querySelector("[data-date-picker-popover]");
    if (!input || !hiddenInput || !toggle || !popover) return;

    let visibleMonth = new Date(today.getFullYear(), today.getMonth(), 1);

    function closeCalendar() {
      popover.hidden = true;
      toggle.setAttribute("aria-expanded", "false");
    }

    function chooseDate(date) {
      input.value = formatVisibleDate(date);
      hiddenInput.value = formatDatabaseDate(date);
      input.dispatchEvent(new Event("input", { bubbles: true }));
      input.dispatchEvent(new Event("change", { bubbles: true }));
      closeCalendar();
      toggle.focus();
    }

    function renderCalendar() {
      popover.replaceChildren();

      const header = document.createElement("div");
      header.className = "date-picker-calendar-header";
      const previous = document.createElement("button");
      previous.type = "button";
      previous.setAttribute("aria-label", "Mes anterior");
      previous.textContent = "‹";
      previous.disabled =
        visibleMonth <= new Date(today.getFullYear(), today.getMonth(), 1);
      previous.addEventListener("click", () => {
        visibleMonth.setMonth(visibleMonth.getMonth() - 1);
        renderCalendar();
      });

      const title = document.createElement("strong");
      title.className = "text-center text-capitalize";
      title.textContent = new Intl.DateTimeFormat(document.documentElement.lang, {
        month: "long",
        year: "numeric",
      }).format(visibleMonth);

      const next = document.createElement("button");
      next.type = "button";
      next.setAttribute("aria-label", "Mes siguiente");
      next.textContent = "›";
      next.addEventListener("click", () => {
        visibleMonth.setMonth(visibleMonth.getMonth() + 1);
        renderCalendar();
      });

      header.append(previous, title, next);
      popover.append(header);

      const week = document.createElement("div");
      week.className = "date-picker-calendar-week";
      ["L", "M", "M", "J", "V", "S", "D"].forEach((day) => {
        const label = document.createElement("span");
        label.textContent = day;
        week.append(label);
      });
      popover.append(week);

      const days = document.createElement("div");
      days.className = "date-picker-calendar-days";
      const firstDay = new Date(
        visibleMonth.getFullYear(),
        visibleMonth.getMonth(),
        1,
      );
      const offset = (firstDay.getDay() + 6) % 7;
      for (let index = 0; index < offset; index += 1) {
        days.append(document.createElement("span"));
      }

      const daysInMonth = new Date(
        visibleMonth.getFullYear(),
        visibleMonth.getMonth() + 1,
        0,
      ).getDate();
      const selectedDate = parseVisibleDate(input.value);
      for (let day = 1; day <= daysInMonth; day += 1) {
        const date = new Date(
          visibleMonth.getFullYear(),
          visibleMonth.getMonth(),
          day,
          12,
        );
        const button = document.createElement("button");
        button.type = "button";
        button.className = "date-picker-calendar-day";
        button.textContent = String(day);
        button.disabled = date < today;
        button.setAttribute(
          "aria-label",
          new Intl.DateTimeFormat(document.documentElement.lang, {
            dateStyle: "long",
          }).format(date),
        );
        if (sameDate(date, selectedDate)) {
          button.classList.add("is-selected");
          button.setAttribute("aria-pressed", "true");
        }
        if (sameDate(date, today)) button.setAttribute("aria-current", "date");
        button.addEventListener("click", () => chooseDate(date));
        days.append(button);
      }
      popover.append(days);
    }

    input.addEventListener("input", () => {
      const date = parseVisibleDate(input.value);
      hiddenInput.value = date ? formatDatabaseDate(date) : "";
    });

    toggle.addEventListener("click", () => {
      if (!popover.hidden) {
        closeCalendar();
        return;
      }
      const selectedDate = parseVisibleDate(input.value);
      visibleMonth =
        selectedDate && selectedDate >= today
          ? new Date(selectedDate.getFullYear(), selectedDate.getMonth(), 1)
          : new Date(today.getFullYear(), today.getMonth(), 1);
      renderCalendar();
      popover.hidden = false;
      toggle.setAttribute("aria-expanded", "true");
    });

    document.addEventListener("click", (event) => {
      if (!picker.contains(event.target)) closeCalendar();
    });
    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && !popover.hidden) {
        closeCalendar();
        toggle.focus();
      }
    });

    const initialDate = parseVisibleDate(input.value);
    hiddenInput.value = initialDate ? formatDatabaseDate(initialDate) : "";
  });
});
