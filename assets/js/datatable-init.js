(() => {
  if (typeof $ === "undefined" || !$.fn || !$.fn.DataTable) return;

  const es = {
    decimal: "",
    emptyTable: "No hay datos disponibles",
    info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
    infoEmpty: "Mostrando 0 a 0 de 0 registros",
    infoFiltered: "(filtrado de _MAX_ registros)",
    lengthMenu: "Mostrar _MENU_ registros",
    loadingRecords: "Cargando...",
    processing: "Procesando...",
    search: "Buscar:",
    zeroRecords: "No se encontraron resultados",
    paginate: {
      first: "Primero",
      last: "Último",
      next: "Siguiente",
      previous: "Anterior",
    },
  };

  $(document).ready(() => {
    $(".datatable").each(function () {
      const $table = $(this);
      if ($.fn.DataTable.isDataTable($table)) return;

      const enableButtons = $table.data("buttons") !== 0;
      $table.DataTable({
        language: es,
        responsive: true,
        pageLength: 10,
        order: [],
        dom: enableButtons ? "Bfrtip" : "frtip",
        buttons: enableButtons
          ? [
              { extend: "copy", text: "Copiar" },
              { extend: "excel", text: "Excel" },
              { extend: "pdf", text: "PDF" },
              { extend: "print", text: "Imprimir" },
            ]
          : [],
      });
    });
  });
})();
