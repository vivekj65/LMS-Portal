<script>
    const paths = <?php echo json_encode($path); ?>;
    console.log("Training Path Details:", paths);
    

</script>
<h2><?php echo html_escape($path['title']); ?></h2>
<p><strong>Description:</strong> <?php echo html_escape($path['description']); ?></p>

<?php if (!empty($path['courses'])): ?>
    <h4>Courses in this Path:</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Sr.no</th>
                <th>Course Title</th>
                <th>Order</th>
                <th>Optional?</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($path['courses'] as $index => $course): ?>
            <tr>
                <td><?php echo $index + 1; ?></td>
                  <td>
                        <a href="<?php echo site_url('home/course/' . url_title($course['title']) . '/' . $course['id']); ?>">
                            <?php echo html_escape($course['title']); ?>
                        </a>

                    </td>
                <td><?php echo $course['sequence_order']+1; ?></td>
                <td><?php echo $course['is_optional'] ? 'Yes' : 'No'; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No courses assigned to this training path.</p>
<?php endif; ?>
