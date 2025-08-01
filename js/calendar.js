const initCalendar = () => {
  // Calendar
  try {
    const cal = $('input[name="daterange"]');
    if (!cal || cal.length == 0) return;
    cal.daterangepicker(
      {
        opens: "left",
        drops: "up",
        locale: {
          format: "DD.MM.YYYY",
          applyLabel: "Anwenden",
          cancelLabel: "Abbrechen",
        },
      },
      function (start, end, label) {
        console.log(
          "A new date selection was made: " +
          start.format("YYYY-MM-DD") +
          " to " +
          end.format("YYYY-MM-DD")
        );
      }
    );
  } catch (ex) {
    console.log(ex);
  }
};
initCalendar();