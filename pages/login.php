<?php

?>
<div class="container">
    <div class="row justify-content-center align-items-center" style="height: 75vh;">
        <div class="col-12 col-md-6 col-lg-6">
            <?php 

            	// Récupération des alertes
            	if (isset($_SESSION['alert'])){

			?>
			<div class="alert alert-<?= secure($_SESSION['alert']['type']) ?> alert-dismissible fade show text-center" role="alert">
			  	<strong><?= secure($_SESSION['alert']['strong']) ?></strong> <?= secure($_SESSION['alert']['message']) ?>
			  	<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			</div>
			<?php 

					unset($_SESSION['alert']);
				}
			?>
			<form action="?script=login" method="POST">
				<h1 class="display-6 text-center"><em>Connexion</em></h1>
				<div class="mb-3">
		            <label class="form-label" for="inputEmail"><font color="red">*</font> Adresse mail</label>
		            <input type="email" class="form-control" id="inputEmail" name="email"<?php if (!empty($_GET['email'])){ echo ' value="'.secure($_GET['email']).'"'; } ?> required>
		        </div>
		        <div class="mb-3">
		            <label class="form-label" for="inputPassword"><font color="red">*</font> Mot de passe</label>
		            <input type="password" class="form-control" id="inputPassword" name="password" required>
		        </div>
		        <input type="hidden" name="form_id" value="loginForm">
            	<input type="hidden" name="csrf_token" value="<?= secure(getCsrfToken('loginForm')) ?>">
		        <button type="submit" class="btn btn-primary w-100">Se connecter</button>
		    </form>
        </div>
    </div>
</div>