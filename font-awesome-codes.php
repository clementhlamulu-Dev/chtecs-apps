<?php
$pageTitle = 'Font Awesome Codes';

/*
 * Build the icon list straight from css/all.min.css so the table always
 * matches the Font Awesome version the site actually loads.
 * - Icons declared before the Brands @font-face block are Solid (fas).
 * - Icons between the Brands block and the Regular block are Brands (fab).
 */
$icons   = [];
$cssFile = __DIR__ . '/css/all.min.css';

if (is_readable($cssFile)) {
	$css         = file_get_contents($cssFile);
	$brandsStart = strpos($css, '--fa-font-brands');
	$brandsEnd   = strpos($css, '--fa-font-regular');

	$sections = [
		'Solid'  => ['class' => 'fa-solid',  'short' => 'fas', 'css' => substr($css, 0, $brandsStart)],
		'Brands' => ['class' => 'fa-brands', 'short' => 'fab', 'css' => substr($css, $brandsStart, $brandsEnd - $brandsStart)],
	];

	foreach ($sections as $style => $info) {
		preg_match_all('/((?:\.fa-[a-z0-9-]+:before,?)+)\s*\{\s*content:\s*"\\\\([0-9a-f]+)"/i', $info['css'], $matches, PREG_SET_ORDER);

		foreach ($matches as $m) {
			preg_match_all('/\.fa-([a-z0-9-]+):before/i', $m[1], $names);
			$names = $names[1];
			// Use the last selector as the main name (FA lists legacy aliases first).
			$primary = array_pop($names);

			$icons[] = [
				'style'   => $style,
				'name'    => $primary,
				'class'   => $info['class'] . ' fa-' . $primary,
				'short'   => $info['short'] . ' fa-' . $primary,
				'unicode' => strtolower($m[2]),
				'aliases' => $names,
			];
		}
	}
}
?>
<!DOCTYPE html>
<html lang="eng">

<head>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<title>KBC Compliance Tracker System |
		<?php echo $pageTitle ?></title>
	<?php include ('includes/metadata.php'); ?>
	<?php include ('includes/head.php'); ?>
	<style>
		.fa-toolbar { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; margin-bottom: 15px; }
		.fa-toolbar input, .fa-toolbar select { max-width: 320px; }
		.fa-count { color: #666; font-size: 14px; }
		.fa-table td { vertical-align: middle; }
		.fa-table .fa-preview { font-size: 24px; width: 60px; text-align: center; }
		.fa-table code { white-space: nowrap; }
		.fa-copy { cursor: pointer; }
		.fa-copy:hover { text-decoration: underline; }
		.fa-alias { color: #888; font-size: 12px; }
	</style>
</head>

<body id="font-awesome-codes">
	<?php include ('includes/header.php'); ?>
	<?php include ('includes/navigation.php'); ?>
	<?php include ('includes/report-tools.php'); ?>

	<div id="selectable-content">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="main-page-heading">
						<h1><?php echo $pageTitle ?></h1>
					</div>

					<p>Font Awesome Free 6.0.0 icons loaded from <code>css/all.min.css</code>. Click any code to copy it.
						Add size classes such as <code>fa-lg</code>, <code>fa-2x</code> &hellip; <code>fa-10x</code>, <code>fa-fw</code> (fixed width) or <code>fa-spin</code> to the same element.</p>

					<?php if (empty($icons)): ?>
						<div class="alert alert-warning">Could not read icons from <code>css/all.min.css</code>.</div>
					<?php else: ?>
						<div class="fa-toolbar">
							<input type="text" id="faSearch" class="form-control" placeholder="Search icons (e.g. shield, user, file)...">
							<select id="faStyle" class="form-select">
								<option value="">All styles</option>
								<option value="Solid">Solid (fas)</option>
								<option value="Brands">Brands (fab)</option>
							</select>
							<span class="fa-count"><span id="faCount"><?php echo count($icons) ?></span> icons</span>
						</div>

						<div class="table-responsive">
							<table class="table table-striped table-hover fa-table">
								<thead>
									<tr>
										<th>Icon</th>
										<th>Name</th>
										<th>HTML code</th>
										<th>Unicode / CSS</th>
										<th>Style</th>
									</tr>
								</thead>
								<tbody id="faBody">
									<?php foreach ($icons as $icon):
										$html = '<i class="' . $icon['class'] . '"></i>';
										$search = $icon['name'] . ' ' . implode(' ', $icon['aliases']);
									?>
										<tr data-search="<?php echo htmlspecialchars($search) ?>" data-style="<?php echo $icon['style'] ?>">
											<td class="fa-preview"><i class="<?php echo $icon['class'] ?>"></i></td>
											<td>
												<?php echo htmlspecialchars($icon['name']) ?>
												<?php if (!empty($icon['aliases'])): ?>
													<div class="fa-alias">alias: <?php echo htmlspecialchars(implode(', ', $icon['aliases'])) ?></div>
												<?php endif; ?>
											</td>
											<td><code class="fa-copy" title="Click to copy"><?php echo htmlspecialchars($html) ?></code></td>
											<td>
												<code class="fa-copy" title="Click to copy">\<?php echo $icon['unicode'] ?></code><br>
												<code class="fa-copy" title="Click to copy">&amp;#x<?php echo $icon['unicode'] ?>;</code>
											</td>
											<td><?php echo $icon['style'] ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					<?php endif; ?>

				</div>
			</div>
		</div>
	</div>
	<?php include ('includes/footer.php'); ?>

	<script>
		(function () {
			var search = document.getElementById('faSearch');
			var style  = document.getElementById('faStyle');
			var count  = document.getElementById('faCount');
			var rows   = document.querySelectorAll('#faBody tr');
			if (!search) return;

			function filter() {
				var q = search.value.trim().toLowerCase();
				var s = style.value;
				var shown = 0;
				rows.forEach(function (row) {
					var match = (!q || row.getAttribute('data-search').indexOf(q) !== -1) &&
					            (!s || row.getAttribute('data-style') === s);
					row.style.display = match ? '' : 'none';
					if (match) shown++;
				});
				count.textContent = shown;
			}

			search.addEventListener('input', filter);
			style.addEventListener('change', filter);

			document.getElementById('faBody').addEventListener('click', function (e) {
				var el = e.target.closest('.fa-copy');
				if (!el || !navigator.clipboard) return;
				var text = el.textContent;
				navigator.clipboard.writeText(text).then(function () {
					var old = el.textContent;
					el.textContent = 'Copied!';
					setTimeout(function () { el.textContent = old; }, 800);
				});
			});
		})();
	</script>
</body>

</html>
