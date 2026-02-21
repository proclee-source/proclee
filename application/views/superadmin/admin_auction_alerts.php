<?php $this->load->view('superadmin/header'); ?>

<div class="container-fluid mt-3" style="width: 83%; margin-left: 250px; margin-top: 5rem !important;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold text-primary mb-0">Auction Alerts</h3>
    </div>

    <!-- 🔷 Search Form -->
    <form method="get" class="mb-3 d-flex gap-2">
        <input type="text" name="name" value="<?= htmlspecialchars($this->input->get('name') ?? '') ?>" class="form-control" placeholder="Search Name">
        <input type="text" name="phone" value="<?= htmlspecialchars($this->input->get('phone') ?? '') ?>" class="form-control" placeholder="Search Phone">
        <input type="hidden" name="offset" value="0"> <!-- reset offset -->
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover align-middle mb-0">
                <table class="table table-striped table-bordered table-hover align-middle mb-0" style="table-layout: fixed; word-wrap: break-word;">
                    <thead class="table-primary text-center">
                        <tr>
                            <th style="width:5%;">#</th>
                            <th style="width:15%;">Name</th>
                            <th style="width:15%;">Phone</th>
                            <th style="width:15%;">Email</th>
                            <th style="width:10%;">District</th>
                            <th style="width:10%;">Price Range</th>                           
                           <!-- <th style="width:10%;">Anywhere in City</th>
                            <th style="width:20%;">Specific Locations</th>-->
                            <th style="width:20%;">Location</th>                           
                            <th style="width:15%;">Updated At</th>
                            <th style="width:15%;">Created At</th>
                            <th style="width:8%;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($alerts)) { $counter = $counting; foreach($alerts as $alert) { ?>
                        <tr>
                            <td class="text-center"><?= $counter++ ?></td>
                            <td><?= htmlspecialchars($alert->name) ?></td>
                            <td><?= htmlspecialchars($alert->phone) ?></td>
                            <td><?= htmlspecialchars($alert->email ?? '-') ?></td>
                            <td><?= htmlspecialchars($alert->district ?? '-') ?></td>
                            <td><?= htmlspecialchars($alert->price_range ?? '-') ?></td>
                                                
<td class="text-center" style="white-space: pre-wrap;">
    <?php
        if ($alert->anywhere_in_city) {
            echo 'Anywhere in City';
        } elseif (!empty($alert->specific_locations)) {
            echo htmlspecialchars($alert->specific_locations);
        } else {
            echo '-';
        }
    ?>
</td>

                            <td><?= date('d M Y, h:i A', strtotime($alert->updated_at)) ?></td>
                            <td><?= date('d M Y, h:i A', strtotime($alert->created_at)) ?></td>
<td class="text-center align-middle">
  <a href="javascript:void(0)"
     class="text-danger data-delete"
     data-id="<?= $alert->id ?>">
     <i class="uil uil-trash-alt font-size-18"></i>
  </a>
</td>
                        </tr>
                        <?php } } else { ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted">No Auction Alerts Found</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 🔷 Pagination Links -->
    <div class="d-flex justify-content-center mt-3">
        <?= $this->pagination->create_links(); ?>
    </div>

</div>

<!-- 🔷 Optional CSS for better table handling -->
<style>
    td a {
        display: inline-block;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .pagination {
        position: relative;
        z-index: 1;
    }
</style>

<?php $this->load->view('superadmin/footer'); ?>
<script>
  var base_url = "<?= base_url(); ?>";

$(document).on('click', '.data-delete', function () {
    let el = this;
    let id = $(this).data('id');

    if (!confirm("Are you sure you want to delete this auction?")) return;

    $.ajax({
        url: base_url + "admin_logins/delete_auction",
        type: "POST",
        dataType: "json",
        data: { id: id },
        success: function (res) {
            if (res.status) {
                $(el).closest("tr").remove();
                alert(res.message);
            } else {
                alert(res.message);
            }
        },
        error: function () {
            alert("Something went wrong. Please try again.");
        }
    });
});


</script>
