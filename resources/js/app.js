import bootstrap from "bootstrap/dist/js/bootstrap.bundle.js";
window.bootstrap = bootstrap;

import DataTable from "datatables.net-bs5";
window.DataTable = DataTable;

import "datatables.net-buttons/js/dataTables.buttons.js";
import "datatables.net-buttons-bs5";
import "datatables.net-buttons/js/buttons.html5.js";

import jQuery from "jquery";
window.$ = jQuery;

$.ajaxSetup({
    headers: {
        "X-CSRF-TOKEN": jQuery('meta[name="csrf-token"]').attr("content"),
    },
});

$(document).ready(function () {
    // Company list data table initialization
    const companyTable = new DataTable("#companyTable", {
        processing: true,
        serverSide: true,
        ajax: "api/company",
        lengthMenu: [10, 25, 50, -1],
        layout: {
            topStart: "pageLength",
            top2Start: {
                buttons: [
                    {
                        extend: "csv",
                        text: "Export to CSV",
                        titleAttr: "CSV",
                        action: csvExportAction,
                        footer: false,
                    },
                ],
            },
        },
        columns: [
            { data: "company_name" },
            { data: "email" },
            { data: "phone_number" },
            { data: "repeat_count" },
        ],
        initComplete: function () {
            let that = this;
            this.api()
                .columns([3])
                .every(function () {
                    let column = this;
                    let select = $(
                        '<select class="form-select form-select-sm"><option value="">No Filter</option></select>',
                    )
                        .appendTo($(column.footer()).empty())
                        .on("change", function () {
                            let val = $.fn.dataTable.util.escapeRegex(
                                $(this).val(),
                            );
                            column.search(val ? val : "", false, false).draw();
                        });
                    let ajax_data = that.api().ajax.json().columnFilters;
                    for (let i = 0; i < ajax_data.length; i++) {
                        if (ajax_data[i].column == column[0][0]) {
                            for (
                                let j = 0;
                                j < ajax_data[i].filters.length;
                                j++
                            ) {
                                select.append(
                                    '<option value="' +
                                        ajax_data[i].filters[j].value +
                                        '">' +
                                        ajax_data[i].filters[j].label +
                                        "</option>",
                                );
                            }
                        }
                    }
                });
        },
    });

    function csvExportAction(e, dt, button, config) {
        let self = this;
        let oldStart = dt.settings()[0]._iDisplayStart;
        let cb = function () {};
        dt.one("preXhr", function (e, s, data) {
            data.start = 0;
            data.length = dt.page.info().recordsTotal;
            dt.one("preDraw", function (e, settings) {
                if (button[0].className.indexOf("buttons-csv") >= 0) {
                    $.fn.dataTable.ext.buttons.csvHtml5.available(dt, config)
                        ? $.fn.dataTable.ext.buttons.csvHtml5.action.call(
                              self,
                              e,
                              dt,
                              button,
                              config,
                              cb,
                          )
                        : $.fn.dataTable.ext.buttons.csvFlash.action.call(
                              self,
                              e,
                              dt,
                              button,
                              config,
                              cb,
                          );
                }
                dt.one("preXhr", function (e, s, data) {
                    settings._iDisplayStart = oldStart;
                    data.start = oldStart;
                });
                setTimeout(dt.ajax.reload, 0);
                return false;
            });
        });
        dt.ajax.reload();
        $(".buttons-csv").removeClass("processing");
    }

    $("#csvImportForm").submit(function (e) {
        e.preventDefault();
        let formData = new FormData();
        let files = $("#csvFile")[0].files[0];
        formData.append("csvFile", files);

        $("#csvImportFormBtn").attr("disabled", "disabled");
        $("#csvFile").removeClass("is-invalid");
        $("#csvFile").siblings("div.invalid-feedback").remove();
        $("#invalidRecordsErrors").html("");
        $("#duplicateRecordsErrors").html("");
        $("#successMessage").text("");

        $.ajax({
            url: "api/company",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
        })
            .done(function (res) {
                if (res.invalidRecords.length) {
                    let errorMsg =
                        '<li class="list-group-item list-group-item-danger">Invalid record(s): ' +
                        res.invalidRecords.length +
                        "</li>";
                    errorMsg += "";
                    res.invalidRecords.forEach(function (data) {
                        const csvRow = data.row;
                        const errors = data.errors;
                        let errorDetails = "";
                        for (const property in errors) {
                            errorDetails += `${errors[property]}` + "<br>";
                        }
                        errorMsg +=
                            '<li class="list-group-item list-group-item-danger">Error on row ' +
                            csvRow +
                            ". <br>" +
                            errorDetails +
                            "</li>";
                    });
                    $("#invalidRecordsErrors").html(errorMsg);
                }

                if (res.duplicateRecords.length) {
                    let errorMsg =
                        '<li class="list-group-item list-group-item-warning">Duplicate record(s): ' +
                        res.duplicateRecords.length +
                        "</li>";
                    res.duplicateRecords.forEach(function (data) {
                        const csvRow = data.row;
                        const record = data.data;
                        errorMsg +=
                            '<li class="list-group-item list-group-item-warning">Record at row ' +
                            csvRow +
                            " already exists!" +
                            "<br>Company: " +
                            record["company_name"] +
                            "<br>Email: " +
                            record["email"] +
                            "<br>Phone: " +
                            record["phone_number"] +
                            "</li>";
                    });
                    $("#duplicateRecordsErrors").html(errorMsg);
                }

                if (res.newRecords > 0) {
                    $("#successMessage").text(
                        res.newRecords + " new record(s) added!",
                    );
                }
            })
            .fail(function (res) {
                if (res.responseJSON.errors) {
                    let csvFileErrors =
                        res.responseJSON.errors.csvFile.join(" ");
                    $("#csvFile").addClass("is-invalid");
                    $("#csvFile").after(
                        '<div class="invalid-feedback">' +
                            csvFileErrors +
                            "</div>",
                    );
                }
            })
            .always(function (res) {
                $("#csvImportFormBtn").removeAttr("disabled");
            });
    });
});
