<?php $this->load->view('front/header'); ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" type="text/css"
    href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">

<style>
/* ---------- General Styling ---------- */
section.search_notice {
    padding: 40px 20px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.heading {
    background: linear-gradient(145deg, #ffffff, #f0f4f8);
    padding: 30px 25px;
    border-radius: 20px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    margin-bottom: 35px;
    text-align: center;
    border: 1px solid #e3e6ea;
}

.form-heading {
    font-size: 30px;
    font-weight: 700;
    color: #0A475F;
    margin-bottom: 12px;
}

.form-subheading {
    font-size: 17px;
    color: #555;
    max-width: 750px;
    margin: 0 auto;
    line-height: 1.7;
}

#searchFilterBox {
    background-color: #00597b;
    padding: 12px 15px 10px 15px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    max-width: 600px;
    margin: 15px auto 15px auto;
    text-align: center;
    display: none;
}

#searchInput {
    height: 50px;
    font-size: 16px;
    padding: 10px 20px;
    border: 1px solid #ced4da;
    border-radius: 8px;
    margin-bottom: 6px;
    width: 100%;
}

#searchInput:focus {
    border-color: #28a745;
}

#resultCount small {
    color: #ffeaa7;
    font-size: 15px;
}

#resultCount {
    color: #fff;
    padding-bottom: 3px;
}

/* ---------- Cards Grid ---------- */
#result {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 10px;
    margin: 25px auto 0 auto;
    max-width: 1200px;
    justify-content: center;
}

/* ---------- Simple Card Style ---------- */
.notice-card {
    background: #ffffff;
    border-radius: 10px;
    padding: 20px;
    margin: 0 10px;
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
    display: flex;
    flex-direction: column;
    width: 400px;
    min-height: 350px;
    border: 1px solid #ddd;
    overflow: visible;
}

/* Card Text */
.notice-card h5 {
    color: #0A475F;
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 15px;
    text-align: center;
    padding-right: 10px;
}

.notice-card p {
    font-size: 15px;
    color: #444;
    margin-bottom: 10px;
    line-height: 1.6;
    padding-right: 10px;
    word-wrap: break-word;
}

/* Read More / Less */
.read-more-content {
    display: inline;
}

.read-more-btn {
    color: #28a745;
    font-weight: 600;
    cursor: pointer;
    margin-left: 4px;
    text-decoration: underline;
}

/* See Details Button */
.see-details-btn {
    margin-top: 15px;
    padding: 12px 20px;
    background: linear-gradient(135deg, #0A475F, #1a5f7a);
    color: #fff;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    font-weight: 600;
    text-align: center;
    transition: all 0.3s ease;
    font-size: 16px;
}

.see-details-btn:hover {
    background: linear-gradient(135deg, #fab850, #f39c12);
    color: #0A475F;
    transform: scale(1.05);
}

/* Pagination Center */
#pagination-container .pagination {
    display: flex;
    justify-content: center;
    margin: 20px 0;
}

#pagination-container .pagination li {
    margin: 0 5px;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .form-heading {
        font-size: 26px;
    }

    .form-subheading {
        font-size: 15px;
    }

    #result {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .notice-card {
        width: 100%;
        min-height: auto;
        padding: 15px;
        margin: 0;
    }

    .notice-card h5 {
        font-size: 18px;
        padding-right: 5px;
    }

    .notice-card p {
        font-size: 14px;
        padding-right: 5px;
    }

    .see-details-btn {
        font-size: 14px;
        padding: 10px 15px;
    }
}

@media (min-width: 769px) and (max-width: 1024px) {
    #result {
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }

    .notice-card {
        width: 100%;
        min-height: 350px;
    }
}

@media (min-width: 1025px) {
    #result {
        grid-template-columns: repeat(3, 1fr);
    }

    .notice-card {
        width: 400px;
    }
}

/* Form Input Improvements */
#instantSearchForm input,
#instantSearchForm select {
    border-radius: 50px;
    padding: 16px 22px;
    font-size: 1rem;
    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
    border: 2px solid #ced4da;
    transition: all 0.3s ease-in-out;
    background: #fff;
    height: 50px;
}

#instantSearchForm input:focus,
#instantSearchForm select:focus {
    box-shadow: 0 6px 15px rgba(40, 167, 69, 0.3);
    border-color: #28a745;
    transform: translateY(-2px);
}

#instantSearchForm label {
    font-weight: 600;
    color: #0A475F;
    margin-bottom: 5px;
}

#loadingGif {
    text-align: center;
    margin-top: 25px;
}

#pagination-container {
    overflow-x: auto;
    /* horizontal scroll if too wide */
    -webkit-overflow-scrolling: touch;
    padding-bottom: 10px;
}

#pagination-container .pagination {
    flex-wrap: nowrap;
    /* prevent wrapping */
    white-space: nowrap;
    /* no line breaks */
}

/* Clean, pure radio style */
input[type="radio"] {
    accent-color: #0A475F;
    /* theme color */
    margin-right: 6px;
    cursor: pointer;
    vertical-align: middle;
    appearance: auto !important;
    /* ensures no custom box */
    background: none !important;
    border: none !important;
    box-shadow: none !important;
    outline: none !important;
}

.radio-inline {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-weight: 500;
    color: #333;
    cursor: pointer;
}

.radio-inline input[type="radio"] {
    transform: scale(1.1);
    /* slightly larger circle */
}

@media (max-width: 768px) {
    .radio-inline {
        display: block;
        margin-bottom: 6px;
    }
}
</style>

<section class="banner_section">
    <div class="container">
        <h2>Instant Property Check</h2>
        <div id="main">
            <div class="content">
                <ul class="breadcrumb comman">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                    <li><a href="#!">Instant Property Check</a></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="search_notice notice-pad bg-blue">
    <div class="container">
        <div class="row">
            <div class="col-lg-9 mx-auto mb-lg-5">

                <!-- Heading above form -->
                <div class="heading mb-4">
                    <h2 class="form-heading">Verify Your Property Instantly</h2>
                    <p class="form-subheading">
                        Find your property information instantly — just enter Plot or Khasra No., Colony, and City.
                    </p>
                </div>

                <!-- Property Verification Form -->
                <form class="formsection m-auto" id="instantSearchForm" method="get" onsubmit="return false;">
                    <?= csrftoken() ?>
                    <div class="row">
                        <!-- Plot / Khasra No -->

                        <div class="col-lg-12 mb-3">
                            <label><b>Plot Or Khasra No.</b> <span class="required-asterisk">*</span></label>
                            <input type="text" class="form-control" name="plot_khasra" id="plot_khasra"
                                placeholder="Enter Plot or Khasra No." oninput="this.value=this.value.trim();">
                        </div>


                        <!-- Colony / Village -->
                        <div class="col-lg-12 mb-3">
                            <label><b>Colony Or Village</b></label>
                            <input type="text" class="form-control" name="colony_or_village" id="colony_or_village"
                                placeholder="Enter Colony or Village Name">
                        </div>


                        <!-- State -->
                        <div class="col-lg-12 mb-3">
                            <label><b>Select State</b></label>
                            <select class="form-control" name="state_id" id="state_id"
                                onchange="selectcity(this.value)">
                                <?php foreach ($statedata as $value): ?>
                                <option value="<?= $value->st_id ?>"><?= $value->st_name ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <!-- City -->
                        <div class="col-lg-12 mb-3">
                            <label><b>Select City</b> <span class="required-asterisk">*</span></label>
                            <select class="form-select" name="city_id" id="city_id">
                                <option value="">Select City</option>
                            </select>
                        </div>

                        <div class="col-lg-12 mb-3">
                            <label class="form-label" style="font-weight:600; color:#0A475F;">Search Type:</label><br>

                            <label class="radio-inline" style="margin-right:20px;">
                                <input type="radio" name="word_type" value="anyword" checked> Any Word Match
                            </label>
                            <label class="radio-inline" style="margin-right:20px;">
                                <input type="radio" name="word_type" value="exact"> Exact Match
                            </label>
                        </div>



                        <!-- Search Button -->
                        <div class="col-lg-12 text-center mt-3">
                            <div id="loadingGif" style="display:none;">
                                <img src="./assets/images/85891-search.gif" style="width: 28%;" alt="loading">
                            </div>
                            <button type="button" class="btn btn-primary" id="submit_btn">Search</button>
                        </div>
                    </div>
                </form>

                <!-- Search Filter (live after results) -->
                <div id="searchFilterBox">
                    <h4 style="color:#fff; font-weight:600;margin-bottom:8px;">🔍Search your property by typing address
                        or any related keyword</h4>
                    <input type="text" id="searchInput" placeholder="Type keyword (name, plot #, etc)" />
                    <div id="resultCount" class="mt-1"><small></small></div>
                </div>

                <!-- Results Container -->
                <div class="row mt-4" id="result"></div>
                <div id="pagination-container" class="text-center"></div>
            </div>
        </div>
    </div>
</section>

<!-- Property Verification Modal -->
<div class="modal fade exampleModalCertificateSeeDetails" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header" style="border-bottom: none; padding: 1rem;">
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-5">
                <h5 class="mb-3">Please wait...</h5>
                <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('front/footer'); ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.14.1/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
function selectcity(stateId) {
    $.ajax({
        url: "<?= base_url('welcome/city') ?>",
        type: "GET",
        data: {
            state_id: stateId
        },
        success: function(data) {
            $('#city_id').html(data).select2({
                width: '100%'
            });
        },
        error: function() {
            console.error('Failed to load cities');
        }
    });
}

$(document).ready(function() {
    $('#state_id, #city_id').select2({
        width: '100%'
    });
    selectcity($('#state_id').val());

    let currentPage = 1;
    const perPage = 12;

    // ✅ Function to update result count text
    function updateResultCount(visible, total) {
        let text = total === 0 ?
            'No results found' :
            `Showing ${visible} of ${total} results`;
        $('#resultCount small').html(text);
    }

    // ✅ Show and reset search filter box
    function addSearchFilter() {
        $('#searchFilterBox').show();
        $('#searchInput').val('');
    }

    // ✅ Hide search filter
    function hideSearchFilter() {
        $('#searchFilterBox').hide();
    }

    // ✅ Handle live search input with debounce
    let searchTimeout;
    $('#searchInput').off('input').on('input', function() {
        clearTimeout(searchTimeout);
        const term = $(this).val().trim();
        searchTimeout = setTimeout(function() {
            fetchSearchResults(1, term);
        }, 500);
    });

    // ✅ Main function to fetch results
    function fetchSearchResults(page = 1, searchTerm = '') {
        currentPage = page;
        const pk = $('#plot_khasra').val().trim();
        const colony = $('#colony_or_village').val().trim();
        const state_id = $('#state_id').val();
        const city_id = $('#city_id').val();
        const word_type = $('input[name="word_type"]:checked').val();

        if (!pk) {
            alert('Enter Plot/Khasra No.');
            return false;
        }
        if (!city_id) {
            alert('Select city');
            return false;
        }

        const params = {
            state_id,
            city_id,
            page: currentPage,
            per_page: perPage,
            search: searchTerm,
            word_type: word_type
        };
        if (pk) {
            if (pk.includes('/')) params.khasra_no = pk;
            else params.plot_no = pk;
        }
        if (colony) {
            params.colony_name = colony;
            params.town = colony;
        }

        $('#loadingGif').show();
        $('#submit_btn').prop('disabled', true).text('Searching...');
        $('#result').empty();
        $('#pagination-container').empty();
        hideSearchFilter();

        $.ajax({
            url: "<?= base_url('get_serchcertificate_instant_property') ?>",
            type: "GET",
            data: params,
            dataType: 'json',
            success: function(res) {
                $('#loadingGif').hide();
                $('#submit_btn').prop('disabled', false).text('Search');
                $('#result').empty();

                const data = res.data.filter[0] || [];
                const totalResults = res.data.pagination ?
                    res.data.pagination.total_records :
                    data.length;

                if (data.length === 0) {
                    $('#result').html(
                        '<div class="alert alert-warning text-center notice-card-parent">No matching property records found.</div>'
                    );
                    hideSearchFilter();
                    return;
                }

                data.forEach(function(act) {
                    const $parent = $('<div>').addClass('notice-card-parent');
                    const $card = $('<div>').addClass('notice-card');

                    function shortenText(text, limit = 30) {
                        if (!text) return '';
                        if (text.length <= limit) return text;
                        return `<span class="short-text">${text.substr(0, limit)}...</span>
                                <span class="full-text" style="display:none;">${text}</span>
                                <span class="read-more-btn">Read more</span>`;
                    }

                    $card.append('<h5>' + (act.name || '—') + '</h5>');
                    $card.append('<p><strong>Plot/Flat/Office/Shop No.: </strong>' +
                        shortenText(act.plot_no) + '</p>');
                    $card.append('<p><strong>Khasra No.: </strong>' + shortenText(act
                        .khasra_no) + '</p>');
                    $card.append('<p><strong>Colony Name: </strong>' + shortenText(act
                        .colony_name) + '</p>');
                    $card.append('<p><strong>Area/Town: </strong>' + shortenText(act.town) +
                        '</p>');
                    $card.append('<p><strong>Tehsil: </strong>' + shortenText(act.tehsil) +
                        '</p>');
                    $card.append('<p><strong>District: </strong>' + shortenText(act
                        .city_name) + '</p>');

                    const $btn = $('<button>')
                        .addClass('see-details-btn')
                        .text('See Details')
                        .click(function() {
                            $('.exampleModalCertificateSeeDetails').modal('show');
                            $('.exampleModalCertificateSeeDetails .modal-body').html(
                                '<h5>Please wait...</h5><div class="spinner-border text-primary mt-3"></div>'
                                );
                            $.getJSON(
                                "<?= base_url('welcome/get_certificate_see_details_ajax') ?>", {
                                    sel_plot_no: act.plot_no || '',
                                    sel_khasra_no: act.khasra_no || '',
                                    sel_colony_name: act.colony_name || '',
                                    sel_city_id: act.city_id || '',
                                    sel_town: act.town || ''
                                },
                                function(response) {
                                    $('.exampleModalCertificateSeeDetails .modal-body')
                                        .html(response.htmldata ||
                                            '<p class="text-danger">No details found.</p>'
                                            );
                                }
                            );
                        });

                    $card.append($btn);
                    $parent.append($card);
                    $('#result').append($parent);
                });

                // ✅ Add Read more toggle
                $('.read-more-btn').off('click').on('click', function() {
                    const $btn = $(this);
                    $btn.siblings('.short-text, .full-text').toggle();
                    $btn.text($btn.text() === 'Read more' ? 'Read less' : 'Read more');
                });

                // ✅ Show search filter & update result count
                addSearchFilter();
                updateResultCount(data.length, totalResults);

                // ✅ Pagination setup
                if (res.data.pagination) {
                    const {
                        current_page,
                        total_pages
                    } = res.data.pagination;
                    let paginationHtml =
                        '<nav aria-label="Page navigation"><ul class="pagination justify-content-center mt-4 flex-wrap">';

                    if (current_page > 1) {
                        paginationHtml +=
                            `<li class="page-item"><a class="page-link" href="#" data-page="${current_page - 1}">Previous</a></li>`;
                    }

                    let startPage = Math.max(1, current_page - 2);
                    let endPage = Math.min(total_pages, current_page + 2);

                    if (startPage > 1) {
                        paginationHtml +=
                            `<li class="page-item"><a class="page-link" href="#" data-page="1">1</a></li>`;
                        if (startPage > 2) paginationHtml +=
                            `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                    }

                    for (let i = startPage; i <= endPage; i++) {
                        paginationHtml +=
                            `<li class="page-item ${i === current_page ? 'active' : ''}"><a class="page-link" href="#" data-page="${i}">${i}</a></li>`;
                    }

                    if (endPage < total_pages) {
                        if (endPage < total_pages - 1) paginationHtml +=
                            `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                        paginationHtml +=
                            `<li class="page-item"><a class="page-link" href="#" data-page="${total_pages}">${total_pages}</a></li>`;
                    }

                    if (current_page < total_pages) {
                        paginationHtml +=
                            `<li class="page-item"><a class="page-link" href="#" data-page="${current_page + 1}">Next</a></li>`;
                    }

                    paginationHtml += '</ul></nav>';
                    $('#pagination-container').html(paginationHtml);

                    $('#pagination-container .pagination a').click(function(e) {
                        e.preventDefault();
                        const page = $(this).data('page');
                        if (page) fetchSearchResults(page, searchTerm);
                    });
                }
            },
            error: function() {
                $('#loadingGif').hide();
                $('#submit_btn').prop('disabled', false).text('Search');
                alert('Error fetching data');
            }
        });
    }

    // ✅ Initial Search Button Click
    $('#submit_btn').click(function() {
        fetchSearchResults(1);
    });
});
</script>