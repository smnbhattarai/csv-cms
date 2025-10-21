import bootstrap from "bootstrap/dist/js/bootstrap.bundle.js";
window.bootstrap = bootstrap;

import DataTable from "datatables.net-bs5";
window.DataTable = DataTable;

import jQuery from "jquery";
window.$ = jQuery;

$.ajaxSetup({
    headers: {
        "X-CSRF-TOKEN": jQuery('meta[name="csrf-token"]').attr("content"),
    },
});

$(document).ready(function () {
    new DataTable("#companyTable", {
        processing: true,
        serverSide: true,
        ajax: "api/company",
        columns: [
            { data: "company_name" },
            { data: "email" },
            { data: "phone_number" },
            { data: "repeat_count" },
        ],
    });
});
