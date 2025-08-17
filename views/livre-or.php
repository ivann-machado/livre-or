		<article id="comments" class="panel">
			<header>
				<h2>Commentaires</h2>
			</header>
			<p>
				<?php if (isset($_SESSION['user'])): ?>
					<a href="#addcomment" class="button primary">Ajouter un commentaire</a>
				<?php else: ?>
					<a href="#login" class="button primary">Connectez-vous pour ajouter un commentaire</a>
				<?php endif; ?>
			</p>
			<section>
				<div class="row">
					<?php
					foreach ($comments as $key => $value) {
						$date = new DateTime($value['date']);
						$dateFormatted = $date->format('d/m/Y H:i:s');
						$comment = htmlspecialchars($value['commentaire']);
						$user = htmlspecialchars($value['login']);
						?>
						<div class="col-12 col-6-medium col-4-large">
							<div class="box">
								<h3>Commentaire de <span class="user"><?php echo $user ?></span> le <?php echo $dateFormatted; ?></h3>
								<p><?php echo $comment ?></p>
							</div>
							<?php 
						}
						if (isset($_GET['page']) && is_numeric($_GET['page'])) {
							$page = intval($_GET['page']);
						} else {
							$page = 1;
						}
						if ($pages > 1): ?>
							<nav class="pagination">
								<ul>
									<?php
									$range = 2;
									$start = max(1, $page - $range);
									$end = min($pages, $page + $range);

									if ($start > 1): ?>
										<li><a href="?page=1#comments">1</a></li>
										<?php if ($start > 2): ?>
											<li>...</li>
										<?php endif;
									endif;

									for ($i = $start; $i <= $end; $i++): ?>
										<li class="<?php echo $i === $page ? 'active' : '' ?>">
											<a href="?page=<?php echo $i ?>#comments"><?php echo $i ?></a>
										</li>
									<?php endfor;

									if ($end < $pages):
										if ($end < $pages - 1): ?>
											<li>...</li>
										<?php endif; ?>
										<li><a href="?page=<?php echo $pages ?>#comments"><?php echo $pages ?></a></li>
									<?php endif; ?>
								</ul>
							</nav>
						<?php endif;
						if (empty($comments)): ?>
							<div class="col-12"><p>Aucun commentaire pour le moment.</p></div>
						<?php endif; ?>
					</div>
				</div>
			</section>
		</article>