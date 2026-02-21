
<h3>Edit Builder</h3>

<!-- Form Section -->
<form action="<?= base_url('admin/builders/update/' . $builder->id) ?>" method="post" class="edit-builder-form">

    <div class="form-group">
        <label for="builder_name">Builder Name</label>
        <input type="text" name="builder_name" value="<?= htmlspecialchars($builder->name) ?>" required class="form-control">
    </div>

    <div class="form-group">
        <label for="city_name">City</label>
        <input type="text" id="city_name" name="city_name" value="<?= htmlspecialchars($builder->cid) ?>" required class="form-control">
    </div>

    <h4>Projects</h4>
    <?php if (isset($projects) && !empty($projects)): ?>
        <?php foreach ($projects as $project): ?>
            <div class="form-group">
                <label for="project_name">Project Name</label>
                <input type="text" name="project_name" value="<?= htmlspecialchars($project->name) ?>" required class="form-control">
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No projects found for this builder.</p>
    <?php endif; ?>

    <!-- Confirm Changes Button -->
    <button type="submit" name="confirm_changes" class="btn btn-success">Confirm Changes</button>
</form>

<!-- Internal CSS -->
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f9;
        margin: 0;
        padding: 20px;
    }

    h3 {
        color: #4CAF50;
        text-align: center;
        margin-bottom: 20px;
    }

    .edit-builder-form {
        max-width: 600px;
        margin: 0 auto;
        background-color: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        font-size: 16px;
        color: #333;
        display: block;
        margin-bottom: 8px;
    }

    .form-group input {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 16px;
        box-sizing: border-box;
    }

    .form-group input:focus {
        border-color: #4CAF50;
        outline: none;
    }

    button[type="submit"] {
        background-color: #4CAF50;
        color: white;
        border: none;
        padding: 12px 20px;
        font-size: 16px;
        cursor: pointer;
        width: 100%;
        border-radius: 4px;
        transition: background-color 0.3s;
    }

    button[type="submit"]:hover {
        background-color: #45a049;
    }

    h4 {
        margin-top: 30px;
        color: #333;
        font-size: 18px;
    }

    p {
        font-size: 16px;
        color: #555;
    }

    /* Media query for smaller screens */
    @media (max-width: 600px) {
        .edit-builder-form {
            padding: 15px;
        }

        .form-group input {
            padding: 10px;
            font-size: 14px;
        }

        button[type="submit"] {
            padding: 10px;
        }
    }
</style>
