$(document).ready(function () {
    $(document).ajaxStart(function () {
        $("#global-loader").fadeIn();
    });
    $(document).ajaxStop(function () {
        $("#global-loader").fadeOut();
    });

    refreshTextEditor();
    loadVehicleAPI();
    // loadSelect2();
    provinceSelect();
});

function refreshTextEditor() {
    RTE_DefaultConfig.url_base = "richtexteditor";
    var editorConfig = {
        tabSpaces: "&nbsp;&nbsp;&nbsp;",
    };
    // var editor1 = new RichTextEditor(".rte", editor1cfg);
    document.querySelectorAll("textarea.rte").forEach(function (el) {
        new RichTextEditor(el, editorConfig);
    });
}

function loadVehicleAPI(year = null) {
    let currentYear = new Date().getFullYear();
    $("#car-year").empty().append('<option value="">Select Year</option>');

    for (let y = currentYear; y >= 1950; y--) {
        let selected = year !== null && parseInt(year) === y ? "selected" : "";
        $("#car-year").append(`<option value="${y}" ${selected}>${y}</option>`);
    }

    // When Year selected → Fetch Makes
    $("#car-year").on("change", function () {
        let year = $(this).val();
        $("#car-make")
            .empty()
            .append('<option value="">Loading...</option>')
            .prop("disabled", true);
        $("#car-model")
            .empty()
            .append('<option value="">Select Model</option>')
            .prop("disabled", true);
        $("#car-style")
            .empty()
            .append('<option value="">Select Style</option>')
            .prop("disabled", true);

        if (year) {
            fetch(
                `https://vpic.nhtsa.dot.gov/api/vehicles/GetMakesForVehicleType/car?format=json`
            )
                .then((response) => response.json())
                .then((data) => {
                    $("#car-make")
                        .empty()
                        .append('<option value="">Select Make</option>');
                    data.Results.forEach((make) => {
                        $("#car-make").append(
                            `<option value="${make.MakeName}">${make.MakeName}</option>`
                        );
                    });
                    $("#car-make").prop("disabled", false);
                });
        }
    });

    // When Make selected → Fetch Models
    $("#car-make").on("change", function () {
        let make = $(this).val();
        $("#car-model")
            .empty()
            .append('<option value="">Loading...</option>')
            .prop("disabled", true);
        $("#car-style")
            .empty()
            .append('<option value="">Select Style</option>')
            .prop("disabled", true);

        if (make) {
            fetch(
                `https://vpic.nhtsa.dot.gov/api/vehicles/GetModelsForMake/${make}?format=json`
            )
                .then((response) => response.json())
                .then((data) => {
                    $("#car-model")
                        .empty()
                        .append('<option value="">Select Model</option>');
                    data.Results.forEach((model) => {
                        $("#car-model").append(
                            `<option value="${model.Model_Name}">${model.Model_Name}</option>`
                        );
                    });
                    $("#car-model").prop("disabled", false);
                });
        }
    });

    // When Model selected → Fetch Styles (Vehicle Types)
    $("#car-model").on("change", function () {
        let make = $("#car-make").val();
        $("#car-style")
            .empty()
            .append('<option value="">Loading...</option>')
            .prop("disabled", true);

        if (make) {
            fetch(
                `https://vpic.nhtsa.dot.gov/api/vehicles/GetVehicleTypesForMake/${make}?format=json`
            )
                .then((response) => response.json())
                .then((data) => {
                    $("#car-style")
                        .empty()
                        .append('<option value="">Select Style</option>');
                    data.Results.forEach((type) => {
                        $("#car-style").append(
                            `<option value="${type.VehicleTypeName}">${type.VehicleTypeName}</option>`
                        );
                    });
                    $("#car-style").prop("disabled", false);
                });
        }
    });
}

function loadSelect2() {
    // $(".select2").select2({
    //     placeholder: "Select Option",
    //     allowClear: true,
    // });
}

function showAlert(type, title = null, message, options = {}) {
    const defaultTitles = {
        success: "Success!", // e.g. "Success!"
        error: "Oops!", // e.g. "Oops!"
        // warning: @json(__('messages.warning_title')), // optional
        // info: @json(__('messages.info_title')),       // optional
    };

    const defaultOptions = {
        confirmButtonColor: type === "success" ? "#3085d6" : "#d33",
        confirmButtonText: type === "success" ? "OK" : "Close",
    };
    // const swalTitle = @json(__('messages.success_title'));

    const finalOptions = {
        ...defaultOptions,
        ...options,
    };

    Swal.fire({
        icon: type,
        // title: swalTitle,
        title: defaultTitles[type] || title || "",
        html: message,
        ...finalOptions,
    });
}

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function () {
        const btn = event.target.closest("button");
        btn.setAttribute("title", "Copied!");
        btn.classList.add("btn-success");
        setTimeout(() => {
            btn.setAttribute("title", "Copy Link");
            btn.classList.remove("btn-success");
        }, 2000);
    });
}

function provinceSelect() {
    $("#province-select").on("change", function () {
        let provinceId = $(this).val();
        let citySelect = $("#city-select");

        if (provinceId) {
            $.ajax({
                url: "/get-cities",
                type: "GET",
                data: {
                    province_id: provinceId,
                },
                dataType: "json",
                success: function (data) {
                    citySelect
                        .empty()
                        .append("<option value=''>Select City</option>");
                    citySelect.append(data.cities);
                    citySelect.prop("disabled", false);
                },
                error: function () {
                    citySelect
                        .empty()
                        .append("<option value=''>Select City</option>")
                        .prop("disabled", true);
                },
            });
        } else {
            citySelect
                .empty()
                .append("<option value=''>Select City</option>")
                .prop("disabled", true);
        }
    });
}
