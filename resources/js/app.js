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
    // Company list data table initialization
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
                            record["Company Name"] +
                            "<br>Email: " +
                            record["Email"] +
                            "<br>Phone: " +
                            record["Phone Number"] +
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
