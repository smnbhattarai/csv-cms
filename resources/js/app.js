import bootstrap from "bootstrap/dist/js/bootstrap.bundle.js";
window.bootstrap = bootstrap;

import DataTable from "datatables.net-bs5";
window.DataTable = DataTable;

import jQuery from "jquery";
window.jQuery = jQuery;

jQuery.ajaxSetup({
    headers: {
        "X-CSRF-TOKEN": jQuery('meta[name="csrf-token"]').attr("content"),
    },
});
