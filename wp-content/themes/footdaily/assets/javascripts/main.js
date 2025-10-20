jQuery(document).ready(function ($) {
    // Toggle header open/close
    $('.header-button').on('click', function () {
        $('.header').toggleClass('open');
    });

    // Initialize Flatpickr and store instance
    var fp = flatpickr("#match-date", {
        altInput: true,
        allowInput: false,
        clickOpens: true,
        disableMobile: true,
        dateFormat: "Y-m-d",
        defaultDate: "today",
        altFormat: "F j, Y",
        monthSelectorType: "static",
        weekStart: 1,
        locale: {
            firstDayOfWeek: 1,
            weekdays: {
                shorthand: ["S", "M", "T", "W", "T", "F", "S"],
                longhand: ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"]
            }
        },
        onReady: updateAll,
        onChange: updateAll,
        onMonthChange: updateMonthHeader
    });

    // Arrow buttons: navigate one day (desktop + mobile)
    $("#prev-day, #next-day").on("click touchstart", function (e) {
        e.preventDefault();
        if (!fp) return;

        var currentDate = fp.selectedDates[0] || new Date();
        var newDate = new Date(currentDate);
        if ($(this).attr("id") === "prev-day") {
            newDate.setDate(currentDate.getDate() - 1);
        } else {
            newDate.setDate(currentDate.getDate() + 1);
        }
        fp.setDate(newDate, true); // trigger onChange
    });
});

// Combine friendly label + month header updates
function updateAll(selectedDates, dateStr, instance) {
    updateFriendlyLabel(selectedDates, instance);
    updateMonthHeader(instance);
}

// Friendly input labels: Yesterday / Today / Tomorrow / Full date
function updateFriendlyLabel(selectedDates, instance) {
    if (!selectedDates.length) return;

    const date = selectedDates[0];
    const today = new Date();
    const diffDays = Math.round(
        (new Date(date.getFullYear(), date.getMonth(), date.getDate()) -
            new Date(today.getFullYear(), today.getMonth(), today.getDate())) /
        (24 * 60 * 60 * 1000)
    );

    const labelMap = { "-1": "Yesterday", 0: "Today", 1: "Tomorrow" };
    const formatter = new Intl.DateTimeFormat("en-GB", { weekday: "long", day: "numeric", month: "long" });
    const label = labelMap[diffDays] || formatter.format(date);

    if (instance && instance.altInput) {
        instance.altInput.value = label.charAt(0).toUpperCase() + label.slice(1);
    }
}

// Month header text: show "October 2025"
function updateMonthHeader(instance) {
    if (!instance || !instance.monthNav) return;
    const monthNav = instance.monthNav.querySelector(".cur-month");
    if (monthNav) {
        monthNav.textContent = instance.l10n.months.longhand[instance.currentMonth];
    }
}
