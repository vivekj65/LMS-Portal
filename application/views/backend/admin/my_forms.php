<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Recent Forms</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #673ab7;
            --primary-light: #d1c4e9;
            --primary-dark: #5e35b1;
            --text-dark: #202124;
            --text-medium: #5f6368;
            --text-light: #80868b;
            --border-color: #dadce0;
            --hover-bg: #f1f3f4;
            --card-shadow: 0 1px 2px rgba(60,64,67,0.1), 0 1px 3px 1px rgba(60,64,67,0.1);
            --card-shadow-hover: 0 4px 12px rgba(0,0,0,0.1);
            --success-color: #4caf50;
            --warning-color: #ff9800;
            --info-color: #2196f3;
        }
        
        body {
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 0;
            color: var(--text-dark);
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 24px;
        }
        
        .forms-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }
        
        .forms-header h2 {
            margin: 0;
            font-size: 1.75rem;
            font-weight: 600;
            color: var(--text-dark);
        }
        
        .header-actions {
            display: flex;
            gap: 12px;
        }
        
        .filter-btn, .create-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .filter-btn {
            background: white;
            border: 1px solid var(--border-color);
            color: var(--text-medium);
        }
        
        .filter-btn:hover {
            background: var(--hover-bg);
            border-color: var(--primary-light);
        }
        
        .create-btn {
            background: var(--primary-color);
            color: white;
            border: none;
        }
        
        .create-btn:hover {
            background: var(--primary-dark);
            box-shadow: var(--card-shadow-hover);
        }
        
        .forms-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
        }
        
        .form-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
        }
        
        .form-card:hover {
            box-shadow: var(--card-shadow-hover);
            transform: translateY(-4px);
            border-color: #193d8a;
        }
        
        .form-header {
            padding: 16px;
            border-bottom: 1px solid var(--border-color);
            /* background: linear-gradient(135deg, var(--primary-light) 0%, #f3e5f5 100%);
             */
             background:  linear-gradient(to right, #193d8a,#193d8a);
             color: #fff;
        }
        
        .form-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #ffff;
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .form-content {
            padding: 16px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .form-meta {
            margin-bottom: 12px;
            font-size: 0.9rem;
            color: var(--text-medium);
        }
        
        .form-meta strong {
            color: var(--text-dark);
            font-weight: 500;
            display: inline-block;
            min-width: 80px;
        }
        
        .form-dates {
            display: flex;
            gap: 12px;
            margin-bottom: 12px;
        }
        
        .date-range {
            flex: 1;
        }
        
        .form-status {
            display: inline-flex;
            align-items: center;
            font-size: 0.85rem;
            font-weight: 500;
            padding: 4px 12px;
            border-radius: 16px;
            margin-bottom: 12px;
        }
        
        .form-status.pending {
            background: #fff3e0;
            color: var(--warning-color);
        }
        
        .form-status.completed {
            background: #e8f5e9;
            color: var(--success-color);
        }
        
        .form-footer {
            margin-top: auto;
            padding-top: 12px;
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.85rem;
            color: var(--text-light);
        }
        
        .form-creator {
            font-weight: 500;
            color: var(--text-dark);
        }
        
        .form-added {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
            color: var(--text-light);
        }
        
        .empty-state i {
            font-size: 3.5rem;
            margin-bottom: 20px;
            color: var(--primary-light);
            opacity: 0.7;
        }
        
        .empty-state h3 {
            font-weight: 500;
            margin-bottom: 8px;
            color: var(--text-dark);
            font-size: 1.5rem;
        }
        
        .empty-state p {
            margin: 0;
            font-size: 1rem;
        }
        
        @media (max-width: 768px) {
            .forms-grid {
                grid-template-columns: 1fr;
            }
            
            .forms-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
            }
            
            .header-actions {
                width: 100%;
                justify-content: space-between;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="forms-header">
        <h2>Recent Forms</h2>
    </div>
    
    <div class="forms-grid" id="formsGrid">
        <?php if (!empty($forms)): ?>
            <?php foreach ($forms as $form): ?>
                <div class="form-card" onclick="window.location.href='form_fill/<?php echo $form['form_id']; ?>'" style="cursor:pointer;">
                    <div class="form-header">
                        <h3 class="form-title" title="<?php echo htmlspecialchars($form['title']); ?>">
                            <?php echo htmlspecialchars($form['title']); ?>
                        </h3>
                    </div>
                    <div class="form-content">
                        <div class="form-meta">
                            <strong>Description:</strong> <?php echo htmlspecialchars($form['description']); ?>
                        </div>
                        <div class="form-dates">
                            <div class="date-range">
                                <strong>Start:</strong> <?php echo date('d M Y', strtotime($form['start_date'])); ?>
                            </div>
                            <div class="date-range">
                                <strong>End:</strong> <?php echo date('d M Y', strtotime($form['end_date'])); ?>
                            </div>
                        </div>
                        <span class="form-status <?php echo $form['is_completed'] == 1 ? 'completed' : 'pending'; ?>" style="    display: flow;">
                            <i class="fas fa-<?php echo $form['is_completed'] == 1 ? 'check-circle' : 'clock'; ?>"></i> <?php echo $form['is_completed'] == 1 ? 'Completed' : 'Pending'; ?>
                        </span>
                        <div class="form-footer">
                            <div class="form-creator">
                                <?php echo htmlspecialchars($form['creator_first_name'] . ' ' . $form['creator_last_name']); ?>
                            </div>
                            <div class="form-added">
                                <i class="far fa-calendar-alt"></i> <?php echo date('d M Y', strtotime($form['date_added'])); ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-file-alt"></i>
                <h3>No forms yet</h3>
                <p>Create your first form to get started</p>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>