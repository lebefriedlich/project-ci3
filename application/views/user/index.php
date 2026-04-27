<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">User List</h5>
        <button class="btn btn-primary btn-sm" onclick="addUser()">
            <i class="bi bi-plus-lg"></i> Add User
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="userTable">
                    <?php foreach($users as $u): ?>
                    <tr>
                        <td><?= $u->id ?></td>
                        <td><?= $u->name ?></td>
                        <td><?= $u->email ?></td>
                        <td><span class="badge bg-<?= ($u->role == 'admin') ? 'danger' : 'info' ?>"><?= ucfirst($u->role) ?></span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" onclick="editUser(<?= $u->id ?>)">Edit</button>
                            <?php if($u->id != $this->session->userdata('user_id')): ?>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteUser(<?= $u->id ?>)">Delete</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="userModalLabel">Add User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="userForm">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="id" id="userId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" id="userName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" id="userEmail" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password <small class="text-muted">(Leave blank to keep current)</small></label>
                        <input type="password" name="password" id="userPassword" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" id="userRole" class="form-select" required>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function addUser() {
        $('#userForm')[0].reset();
        $('#userId').val('');
        $('#userModalLabel').text('Add User');
        $('#userEmail').prop('readonly', false);
        $('#userModal').modal('show');
    }

    function editUser(id) {
        $.get(`${baseUrl}/user/edit/${id}`, function(data) {
            const user = JSON.parse(data);
            $('#userId').val(user.id);
            $('#userName').val(user.name);
            $('#userEmail').val(user.email).prop('readonly', true);
            $('#userRole').val(user.role);
            $('#userModalLabel').text('Edit User');
            $('#userModal').modal('show');
        });
    }

    $('#userForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#userId').val();
        const url = id ? `${baseUrl}/user/update` : `${baseUrl}/user/store`;
        
        $.post(url, $(this).serialize(), function(res) {
            if (res.status === 'success') {
                showToast(res.message);
                location.reload();
            } else {
                Swal.fire('Error', res.message, 'error');
            }
        }, 'json');
    });

    function deleteUser(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.get(`${baseUrl}/user/delete/${id}`, function(res) {
                    showToast(res.message);
                    location.reload();
                }, 'json');
            }
        });
    }
</script>
