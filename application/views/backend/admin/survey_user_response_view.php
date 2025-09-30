<!DOCTYPE html>
<html>
<head>
    <title>Survey Enrollment User Response</title>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
    <style>
        .pagination {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .pagination span, .pagination a {
            margin: 0 5px;
        }

        .pagination span.current {
            font-weight: bold;
        }
         .pagination-info {
            margin-top: 10px;
            text-align: left;
            font-size: 14px;
            color: #333;
        }

         button {
            background-color: #727CF5;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

    </style>
</head>
<body>
<h4>Survey Enrollment User Response</h4>
 <a href= "javascript:window.history.back();" class="back-button">
      <button style="background-color:#313A46">
         <i class="fa fa-arrow-left"></i> Back
      </button>
    </a>

<table id="surveyenrolhistoryTable" class="display">
    <thead>
        <tr>
            <th>Question Text</th>
            <th>User Response</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($enrolments)): ?>
            <?php foreach ($enrolments as $enrolment): ?>
                <tr>
                    <td><?php echo htmlspecialchars($enrolment['question_text'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($enrolment['response'], ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="3">No data available</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<div class="pagination">
    <?php echo $pagination; ?>
</div>
<script>
    $(document).ready(function() {
        $('#surveyenrolhistoryTable').DataTable({
            "paging": false,
            "searching": false,
            "info": true,
            "lengthChange": false
        });
    });
</script>
</body>
</html>

