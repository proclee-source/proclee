<?php $this->load->view('front/header'); ?>

<div class="container">
    <h1>Builder Trust Files</h1>
    
    <div class="form-group">
        <label for="state">Select State:</label>
        <select id="state" class="form-control">
            <option value="">Select State</option>
            <?php foreach($states as $state): ?>
                <option value="<?= $state->id ?>"><?= $state->name ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="city">Select City:</label>
        <select id="city" class="form-control" disabled>
            <option value="">Select City</option>
        </select>
    </div>

    <div id="builders-list">
        <!-- Builders will be loaded here -->
    </div>

    <!-- Button for Redirection -->
    <div class="text-center mt-4">
        <a href="<?= base_url('BuilderController/uploadStagingBuilder') ?>" class="amam">
            Upload Builders
        </a>
    </div>

</div>

<script>
$(document).ready(function() {
    $('#state').change(function() {
        var state_id = $(this).val();
        if(state_id) {
            $.ajax({
                url: '<?= base_url("builders/get_cities") ?>',
                type: 'GET',
                data: {state_id: state_id},
                success: function(data) {
                    $('#city').html('<option value="">Select City</option>');
                    var cities = JSON.parse(data);
                    $.each(cities, function(key, value) {
                        $('#city').append('<option value="'+ value.id +'">'+ value.name +'</option>');
                    });
                    $('#city').prop('disabled', false);
                }
            });
        } else {
            $('#city').html('<option value="">Select City</option>');
            $('#city').prop('disabled', true);
        }
    });

    $('#city').change(function() {
        var city_id = $(this).val();
        if(city_id) {
            $.ajax({
                url: '<?= base_url("builders/get_builders") ?>',
                type: 'GET',
                data: {city_id: city_id},
                success: function(data) {
                    var builders = JSON.parse(data);
                    var html = '<ul>';
                    $.each(builders, function(key, value) {
                        html += '<li><a href="<?= base_url("builders/builder_projects/") ?>'+ value.id +'">'+ value.name +'</a></li>';
                    });
                    html += '</ul>';
                    $('#builders-list').html(html);
                }
            });
        } else {
            $('#builders-list').html('');
        }
    });
});
</script>

<?php $this->load->view('front/footer'); ?>
