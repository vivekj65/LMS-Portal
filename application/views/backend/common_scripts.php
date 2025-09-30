<?php if ($page_name == 'courses-server-side'): ?>
<script type="text/javascript">
  jQuery(document).ready(function($) {
        $.fn.dataTable.ext.errMode = 'throw';
        console.log('DataTable initialized for courses-server-side');
        var selected_category_id = '<?php echo $selected_category_id; ?>';
        var selected_status = '<?php echo $selected_status; ?>';
        var selected_instructor_id = '<?php echo $selected_instructor_id; ?>';  
        console.log('Selected Category ID: ' + selected_category_id);
        console.log('Selected Status: ' + selected_status);
        
        var table = $('#course-datatable-server-side').DataTable({
            "processing": true,
            "serverSide": true,
            "ajax": {
                "url": "<?php echo site_url(strtolower($this->session->userdata('role')).'/get_courses') ?>",
                "dataType": "json",
                "type": "POST",
                "data": {
                    selected_category_id: '<?php echo $selected_category_id; ?>',
                    selected_status: '<?php echo $selected_status ?>',
                    selected_instructor_id: '<?php echo $selected_instructor_id ?>',
                }
            },
            "columns": [
                { "data": null },  // This will display the dynamic row number
                { "data": "title" },
                { "data": "category" },
                // { "data": "lesson_and_section" },
                { "data": "enrolled_student" },
                { "data": "status" },
                { "data": "actions" },
            ],
            "columnDefs": [
            {
                targets: "_all",
                orderable: false
            },
                            {
                    targets: 0,  // Disable sorting on the first column
                    orderable: false
                },

            ],
             "order": [], 
            "createdRow": function(row, data, dataIndex) {
                // Calculate the row number to display
                var pageInfo = table.page.info();
                var rowNumber = pageInfo.start + dataIndex + 1;  // Calculate the correct row number
                $('td', row).eq(0).html(rowNumber);  // Update the first column with the calculated row number
            }
        });
        $('#course-datatable-server-side_filter input').attr('placeholder', 'Search by Course Title');
    });
  </script>
<?php endif; ?>