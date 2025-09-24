<div class="card-body">
    <form method="post" action="<?= url('admin/users') ?>">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <div class="row">
            <div class="col-md-3 mb-2">
                <input type="text" name="first_name" class="form-control" placeholder="Prénom" required>
            </div>
            <div class="col-md-3 mb-2">
                <input type="text" name="last_name" class="form-control" placeholder="Nom" required>
            </div>
            <div class="col-md-3 mb-2">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
            <div class="col-md-2 mb-2">
                <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
            </div>
            <div class="col-md-1 mb-2">
                <button type="submit" class="btn btn-success w-100"><i class="fas fa-plus"></i></button>
            </div>
        </div>
    </form>
</div>