        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Global AJAX setting for error handling and CSRF
    $.ajaxSetup({
        data: { [csrfName]: csrfHash },
        error: function(xhr) {
            Swal.fire('Error', 'Something went wrong!', 'error');
        }
    });
</script>
</body>
</html>
