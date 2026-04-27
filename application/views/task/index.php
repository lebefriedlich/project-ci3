<?php if($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= $this->session->flashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= $this->session->flashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row mb-3">
    <div class="col-md-6">
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input type="text" id="searchInput" class="form-control" placeholder="Search tasks...">
        </div>
    </div>
    <div class="col-md-3">
        <select id="statusFilter" class="form-select">
            <option value="">All Status</option>
            <option value="pending">Pending</option>
            <option value="done">Done</option>
        </select>
    </div>
    <div class="col-md-3 text-end">
        <button class="btn btn-primary w-100" onclick="addTask()">
            <i class="bi bi-plus-lg"></i> New Task
        </button>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>User</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="taskTable">
                    <!-- Loaded via AJAX for search/filter -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="taskModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="taskModalLabel">New Task</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="taskForm" method="POST" action="<?= base_url('task/store') ?>">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="id" id="taskId">
                <div class="modal-body">
                    <?php if($this->session->userdata('role') == 'admin'): ?>
                    <div class="mb-3">
                        <label class="form-label">Assign To</label>
                        <select name="user_id" id="taskUserId" class="form-select" required>
                            <?php foreach($users as $u): ?>
                            <option value="<?= $u->id ?>"><?= $u->name ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" id="taskTitle" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="taskDesc" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deadline</label>
                        <input type="date" name="deadline" id="taskDeadline" class="form-control" required>
                    </div>
                    <div class="mb-3" id="statusGroup" style="display:none;">
                        <label class="form-label">Status</label>
                        <select name="status" id="taskStatus" class="form-select">
                            <option value="pending">Pending</option>
                            <option value="done">Done</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Task</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        loadTasks();

        $('#searchInput, #statusFilter').on('input change', function() {
            loadTasks();
        });
    });

    function loadTasks() {
        const search = $('#searchInput').val();
        const status = $('#statusFilter').val();
        
        $.get(`${baseUrl}/task/get_data`, { search, status }, function(res) {
            const tasks = res.tasks;
            let html = '';
            
            if (tasks.length === 0) {
                html = '<tr><td colspan="5" class="text-center py-4">No tasks found</td></tr>';
            } else {
                tasks.forEach(t => {
                    const statusBadge = t.status === 'done' ? 'success' : 'warning';
                    html += `
                        <tr>
                            <td>
                                <strong>${t.title}</strong><br>
                                <small class="text-muted">${t.description || ''}</small>
                            </td>
                            <td>${t.user_name}</td>
                            <td>${t.deadline}</td>
                            <td><span class="badge bg-${statusBadge}">${t.status.toUpperCase()}</span></td>
                            <td>
                                <button class="btn btn-sm btn-light" onclick="editTask(${t.id})"><i class="bi bi-pencil"></i></button>
                                <a href="${baseUrl}/task/delete/${t.id}" class="btn btn-sm btn-light text-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    `;
                });
            }
            $('#taskTable').html(html);
        });
    }

    function addTask() {
        $('#taskForm')[0].reset();
        $('#taskForm').attr('action', `${baseUrl}/task/store`);
        $('#taskId').val('');
        $('#taskModalLabel').text('New Task');
        $('#statusGroup').hide();
        $('#taskModal').modal('show');
    }

    function editTask(id) {
        $.get(`${baseUrl}/task/edit/${id}`, function(data) {
            const task = JSON.parse(data);
            $('#taskForm').attr('action', `${baseUrl}/task/update`);
            $('#taskId').val(task.id);
            $('#taskUserId').val(task.user_id);
            $('#taskTitle').val(task.title);
            $('#taskDesc').val(task.description);
            $('#taskDeadline').val(task.deadline);
            $('#taskStatus').val(task.status);
            $('#statusGroup').show();
            $('#taskModalLabel').text('Edit Task');
            $('#taskModal').modal('show');
        });
    }
</script>
