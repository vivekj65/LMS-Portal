<script>
document.addEventListener('DOMContentLoaded', function() {
    const ALL_TRAININGPATHS = <?php echo json_encode($training_paths); ?>;
    const ALL_MANDs = <?php echo json_encode($is_mandatory_training_paths); ?>;
    const ASSIGNED_PATHS = <?php echo json_encode($assigned_training_paths); ?>;

    console.log("Available training paths:", ALL_TRAININGPATHS);
    console.log("Mandatory training paths:", ALL_MANDs);
    console.log("Assigned training paths:", ASSIGNED_PATHS);
    // Populate course dropdown

});
</script>



<h1> Assigned Training Paths</h1>





<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($assigned_training_paths)): ?>
        <?php $i = 1; ?>
        <?php foreach ($assigned_training_paths as $path): ?>
        <tr>
            <td><?php echo $i ++; ?></td>
            <td>
                <a href="<?php echo site_url('user/viewTrainingPath/' . $path->id); ?>">
                    <?php echo $path->title; ?>
                </a>
            </td>
            <td><?php echo $path->description; ?></td>

        </tr>
        <?php endforeach; ?>
        <?php else: ?>
        <tr>
            <td colspan="4">No training paths found.</td>
        </tr>
        <?php endif; ?>
    </tbody>
</table>



<h1>Mandatory Training Paths</h1>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($is_mandatory_training_paths)): ?>
        <?php $i = 1; ?>
        <?php foreach ($is_mandatory_training_paths as $path): ?>
        <tr>
            <td><?php echo $i ++; ?></td>
            <td>
                <a href="<?php echo site_url('user/viewTrainingPath/' . $path->id); ?>">
                    <?php echo $path->title; ?>
                </a>
            </td>
            <td><?php echo $path->description; ?></td>

        </tr>
        <?php endforeach; ?>
        <?php else: ?>
        <tr>
            <td colspan="4">No training paths found.</td>
        </tr>
        <?php endif; ?>
    </tbody>
</table>