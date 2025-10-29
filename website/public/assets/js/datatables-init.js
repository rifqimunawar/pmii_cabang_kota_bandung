function initDataTable(selector, ajaxUrl, columns, addButtonHtml = null) {
  const table = $(selector).DataTable({
    processing: true,
    serverSide: true,
    ajax: ajaxUrl,
    columns: columns,
    dom:
      "<'row mb-3'<'col-sm-4'l><'col-sm-6'f><'col-sm-2 text-center custom-toolbar'>>" +
      "t" +
      "<'d-flex align-items-center mt-3'<'me-auto'i><'mb-0'p>>",
    lengthMenu: [10, 20, 30, 40, 50, 100, 500, 1000],
    responsive: true,
    initComplete: function () {
      if (addButtonHtml) {
        $(".custom-toolbar").html(addButtonHtml);
      }
    },
  });

  return table;
}
