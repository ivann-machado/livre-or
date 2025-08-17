		<article id="addcomment" class="panel">
			<header>
				<h2>Laisser un commentaire dans le livre d'or</h2>
			</header>
			<form action="./post.php" method="post">
				<div class="row">
					<?php if ((isset($_GET['error']) && isset($_SESSION['error']))XOR (isset($_GET['success']) && isset($_SESSION['success']))): ?>
						<div class="col-12"><div class="<?php echo isset($_SESSION['error']) ? 'red' : 'green'?>box"><?php echo isset($_SESSION['error']) ? htmlspecialchars($_SESSION['error']) : htmlspecialchars($_SESSION['success']) ?></div></div>
					<?php endif;?>
					<div class="col-12">
						<label for="commentaire">Commentaire</label>
						<textarea id="commentaire" name="commentaire" required></textarea>
					</div>
					<div class="col-12">
						<input type="submit" value="Envoyer" />
					</div>
				</div>
			</form>
		</article>