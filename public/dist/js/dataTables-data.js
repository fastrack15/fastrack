/*DataTable Init*/

"use strict";

$(document).ready(function () {
  // fungsi untuk buat titik pada angka
  function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
  }

  // datatables document
  let selectedRuasId = "";
  let selectedCategoryId = "";
  let selectedCriteriaId = "";
  let selectedTags = [];

  const table = $("#datable_5").DataTable({
    responsive: true,
    processing: true,
    serverSide: true,
    autoWidth: false,
    order: [[5, "desc"]],
    language: {
      search: "",
      searchPlaceholder: "Search",
      sLengthMenu: "_MENU_items",
    },
    // 🔥 Inilah bagian penting untuk mengubah 6,929 → 6.929
    infoCallback: function (settings, start, end, max, total, pre) {
      return `Showing ${formatNumber(start)} to ${formatNumber(
        end
      )} of ${formatNumber(total)} entries`;
    },
    ajax: {
      url: "/beranda/document/getData",
      type: "POST",
      error: function (xhr, error, code) {
        console.log("AJAX Error:", xhr.responseText);
      },
      data: function (d) {
        d.ruas_id = selectedRuasId;
        d.category_id = selectedCategoryId;
        d.criteria_id = selectedCriteriaId;
        d.tags = selectedTags;
      },
    },
    columns: [
      {
        data: "action",
        orderable: false,
        searchable: false,
        className: "text-center",
      },
      {
        data: "subject",
        render: function (data, type, row) {
          return `
        <div class="text-truncate text-left" data-toggle="tooltip" data-placement="top" title="${data}">
          ${data}
        </div>`;
        },
        className: "td-truncate align-middle",
      },
      {
        data: "filename",
        render: function (data, type, row) {
          return `
        <div class="text-truncate text-left" data-toggle="tooltip" data-placement="top" title="${data}">
          ${data}
        </div>`;
        },
        className: "td-truncate align-middle",
      },
      { data: "filetype" },
      {
        data: "ruas_name",
        render: function (data) {
          return `
        <div class="text-truncate text-left" data-toggle="tooltip" data-placement="top" title="${data}">
          ${data}
        </div>`;
        },
        className: "td-truncate--small align-middle",
      },
      {
        data: "document_date",
        render: function (data) {
          const date = new Date(data);
          return date.toLocaleDateString("id-ID").replace(/\//g, "-"); // format tanggal di JS
        },
      },
      {
        data: "filesize",
        render: function (data) {
          if (!data || isNaN(data)) return "0 KB";

          // konversi dari byte ke ukuran yang sesuai
          const units = ["Bytes", "KB", "MB", "GB", "TB"];
          let size = parseFloat(data);
          let unitIndex = 0;

          while (size >= 1024 && unitIndex < units.length - 1) {
            size /= 1024;
            unitIndex++;
          }

          // Jika hasil < 1 dan bukan Bytes → tampilkan dengan 1 angka di belakang koma
          // Jika hasil >= 1 → maksimal 1 angka di belakang koma
          const formatted =
            size >= 10
              ? size.toFixed(0) // contoh: 10 MB, 123 MB → tidak ada desimal
              : size.toFixed(1); // contoh: 0.1 GB, 1.2 MB

          return `${formatted} ${units[unitIndex]}`;
        },
      },
    ],
  });

  // 🔹 Hapus tooltip yang sedang terbuka saat table reload dimulai
  table.on("preXhr.dt", function () {
    // Destroy dan hide semua tooltip sebelum AJAX dimulai
    $('[data-toggle="tooltip"]').tooltip("dispose");
    // Hide semua popper element yang mungkin masih tersisa
    document.querySelectorAll('[role="tooltip"]').forEach((el) => {
      el.style.display = "none";
      el.remove();
    });
  });

  $("#datable_5").on("draw.dt", function () {
    feather.replace(); // render ulang feather icon setelah tabel di-load via AJAX
    $('[data-toggle="tooltip"]').tooltip();
  });

  // 🔥 Event klik filter ruas
  $("#ruasSelect").on("change", function () {
    selectedRuasId = $(this).val();
    table.ajax.reload();
  });

  // 🔥 Event klik filter category
  $("#categorySelect").on("change", function () {
    selectedCategoryId = $(this).val();
    selectedCriteriaId = "";
    $("#criteriaSelect").val("").trigger("change");
    table.ajax.reload();
  });

  // 🔥 Event klik filter criteria
  $("#criteriaSelect").on("change", function () {
    selectedCriteriaId = $(this).val();
    table.ajax.reload();
  });

  // 🔥 Event klik filter tags
  $("#input_tags_filter").on("change", function () {
    selectedTags = $(this).val();
    table.ajax.reload();
  });

  // datatables category
  $("#datable_1").DataTable({
    responsive: false,
    deferRender: true,
    autoWidth: false,
    stateSave: true,
    order: [],
    language: {
      search: "",
      searchPlaceholder: "Search",
      buttons: ["copy", "csv", "excel", "pdf", "print"],
      sLengthMenu: "_MENU_items",
    },
  });

  $("#datable_2").DataTable({
    responsive: false,
    deferRender: true,
    autoWidth: false,
    stateSave: true,
    order: [],
    language: {
      search: "",
      searchPlaceholder: "Search",
      buttons: ["copy", "csv", "excel", "pdf", "print"],
      sLengthMenu: "_MENU_items",
    },
  });
});
