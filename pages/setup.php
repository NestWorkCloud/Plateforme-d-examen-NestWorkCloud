<?php

?>
<!-- Affichage sur mobile -->
<div class="container d-md-none">
	<div class="d-flex justify-content-center py-4">
	  	<div class="col-12">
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
				<form action="?script=setup" method="POST">
					<h1 class="display-6 text-center"><em>Installation de la plate-forme</em></h1>
					<div class="mb-3">
			            <label class="form-label" for="inputFirstName"><font color="red">*</font> Prénom</label>
						<input type="text" class="form-control" id="inputFirstName" name="firstName"<?php if (!empty($_GET['firstName'])){ echo ' value="'.secure($_GET['firstName']).'"'; } ?> required>
			        </div>
			        <div class="mb-3">
			            <label class="form-label" for="inputLastName"><font color="red">*</font> Nom</label>
						<input type="text" class="form-control" id="inputLastName" name="lastName"<?php if (!empty($_GET['lastName'])){ echo ' value="'.secure($_GET['lastName']).'"'; } ?> required>
			        </div>
			        <div class="mb-3">
			            <label class="form-label" for="inputEmail"><font color="red">*</font> Adresse mail</label>
			            <input type="email" class="form-control" id="inputEmail" name="email"<?php if (!empty($_GET['email'])){ echo ' value="'.secure($_GET['email']).'"'; } ?> required>
			        </div>
			        <div class="mb-3">
			            <label class="form-label" for="inputPassword"><font color="red">*</font> Mot de passe</label>
			            <input type="password" class="form-control" id="inputPassword" name="password" required>
			            <?php 

				  			// Affichage de la notice pour le mot de passe
				  			if (!empty($passwordRequired)){
				  				$passwordNotice = passwordNotice($passwordRequired);
							    echo '<div class="form-text">'.$passwordNotice.'</div>';
				  			}

				  		?>
			        </div>
			        <div class="mb-3">
			            <label class="form-label" for="inputConfirmPassword"><font color="red">*</font> Confirmation du mot de passe</label>
			            <input type="password" class="form-control" id="inputConfirmPassword" name="confirmPassword" required>
			            <?php 

				  			// Affichage de la notice pour le mot de passe
				  			if (!empty($passwordRequired)){
				  				$passwordNotice = passwordNotice($passwordRequired);
							    echo '<div class="form-text">'.$passwordNotice.'</div>';
				  			}

				  		?>
			        </div>
			        <button type="submit" class="btn btn-primary w-100 t-1">Installer la plate-forme</button>
				    <input type="hidden" name="form_id" value="setupForm">
		            <input type="hidden" name="csrf_token" value="<?= secure(getCsrfToken('setupForm')) ?>">
			    </form>
			</div>
	  	</div>
	</div>
</div>

<!-- Affichage sur ordinateur -->
<div class="container d-none d-md-block">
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
			<form action="?script=setup" method="POST">
				<h1 class="display-6 text-center"><em>Installation de la plate-forme</em></h1>
				<div class="mb-3">
		            <label class="form-label" for="inputFirstName"><font color="red">*</font> Prénom</label>
					<input type="text" class="form-control" id="inputFirstName" name="firstName"<?php if (!empty($_GET['firstName'])){ echo ' value="'.secure($_GET['firstName']).'"'; } ?> required>
		        </div>
		        <div class="mb-3">
		            <label class="form-label" for="inputLastName"><font color="red">*</font> Nom</label>
					<input type="text" class="form-control" id="inputLastName" name="lastName"<?php if (!empty($_GET['lastName'])){ echo ' value="'.secure($_GET['lastName']).'"'; } ?> required>
		        </div>
		        <div class="mb-3">
		            <label class="form-label" for="inputEmail"><font color="red">*</font> Adresse mail</label>
		            <input type="email" class="form-control" id="inputEmail" name="email"<?php if (!empty($_GET['email'])){ echo ' value="'.secure($_GET['email']).'"'; } ?> required>
		        </div>
		        <div class="mb-3">
		            <label class="form-label" for="inputPassword"><font color="red">*</font> Mot de passe</label>
		            <input type="password" class="form-control" id="inputPassword" name="password" required>
		            <?php

			  			// Affichage de la notice pour le mot de passe
			  			if (!empty($passwordRequired)){
			  				$passwordNotice = passwordNotice($passwordRequired);
						    echo '<div class="form-text">'.$passwordNotice.'</div>';
			  			}

			  		?>
		        </div>
		        <div class="mb-3">
		            <label class="form-label" for="inputConfirmPassword"><font color="red">*</font> Confirmation du mot de passe</label>
		            <input type="password" class="form-control" id="inputConfirmPassword" name="confirmPassword" required>
		            <?php 

			  			// Affichage de la notice pour le mot de passe
			  			if (!empty($passwordRequired)){
			  				$passwordNotice = passwordNotice($passwordRequired);
						    echo '<div class="form-text">'.$passwordNotice.'</div>';
			  			}

			  		?>
		        </div>
		        <button type="submit" class="btn btn-primary w-100 t-1">Installer la plate-forme</button>
			    <input type="hidden" name="form_id" value="setupForm">
	            <input type="hidden" name="csrf_token" value="<?= secure(getCsrfToken('setupForm')) ?>">
		    </form>
	  	</div>
	</div>
</div>
