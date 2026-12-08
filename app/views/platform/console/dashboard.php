<?php
/** Tauler de la plataforma. */
use Cros\Core\Icons;
use Cros\Platform\Instance;
?>
<div class="grid-cards">
  <div class="kpi">
    <div class="kpi__label"><?= Icons::svg('run', 'icon', 16) ?> Instàncies</div>
    <div class="kpi__value"><?= (int) $stats['instances'] ?></div>
    <div class="kpi__foot"><?= (int) $stats['active'] ?> en marxa · <?= (int) $stats['published'] ?> publicades</div>
  </div>
  <div class="kpi">
    <div class="kpi__label"><?= Icons::svg('users', 'icon', 16) ?> Clients</div>
    <div class="kpi__value"><?= (int) $stats['clients'] ?></div>
    <div class="kpi__foot">entitats amb el web en actiu</div>
  </div>
  <div class="kpi">
    <div class="kpi__label"><?= Icons::svg('mail', 'icon', 16) ?> Sol·licituds</div>
    <div class="kpi__value"><?= (int) $stats['pending'] ?></div>
    <div class="kpi__foot">esperant resposta</div>
  </div>
  <div class="kpi">
    <div class="kpi__label"><?= Icons::svg('chart', 'icon', 16) ?> Inscripcions</div>
    <div class="kpi__value"><?= number_format((int) $stats['registrations'], 0, ',', '.') ?></div>
    <div class="kpi__foot">sumades de tots els cros</div>
  </div>
</div>

<?php if ($failing): ?>
  <div class="alert alert--error mt-2">
    <strong><?= count($failing) === 1 ? 'Un web no respon' : count($failing) . ' webs no responen' ?>:</strong>
    <ul style="margin:.4rem 0 0;padding-left:1.2rem">
      <?php foreach ($failing as $row): ?>
        <li>
          <a href="<?= e(url('/instancies/' . (int) $row['id'])) ?>"><?= e($row['slug']) ?></a>
          — <?= e((string) ($row['health_error'] ?? 'sense detall')) ?>
          <?php if (!empty($row['health_since'])): ?>
            <small class="text-soft">(des de les <?= e(substr((string) $row['health_since'], 11, 5)) ?>)</small>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<?php
// El certificat del servidor. El panell no el pot renovar —per això cal ser
// root— però sí dir com està i deixar l'ordre a punt de copiar.
$certDies = (int) ($certificate['days'] ?? 0);
// Mentre la vigilància no l'hagi mirat mai, no se'n diu res.
$certAvis = ($certificate['checked_at'] ?? '') !== ''
    && ($certificate['error'] !== '' || $certDies <= 21);
?>
<?php if ($certAvis): ?>
  <div class="alert alert--<?= $certificate['error'] !== '' || $certDies <= 7 ? 'error' : 'warning' ?> mt-2">
    <?php if ($certificate['error'] !== ''): ?>
      <strong>No s'ha pogut llegir el certificat de <?= e((string) $certificate['host']) ?>:</strong>
      <?= e((string) $certificate['error']) ?>.
      Si el web va per HTTP, val la pena posar-hi un certificat: les contrasenyes i les
      dades de les inscripcions viatgen sense xifrar.
    <?php elseif ($certDies <= 0): ?>
      <strong>El certificat ha caducat.</strong>
      Qui entri als webs es trobarà l'avís de seguretat del navegador.
    <?php else: ?>
      <strong>El certificat caduca d'aquí a <?= $certDies ?> <?= $certDies === 1 ? 'dia' : 'dies' ?></strong>
      (<?= e(date('d/m/Y', strtotime((string) $certificate['expires_at']))) ?>).
    <?php endif; ?>
    <?php if (!empty($certificateCommand)): ?>
      <div class="mt-1">Al servidor, com a root:
        <code class="mono"><?= e((string) $certificateCommand) ?></code>
      </div>
    <?php endif; ?>
  </div>
<?php endif; ?>

<?php if (($dns['checked_at'] ?? '') !== '' && !($dns['wildcard'] ?? true)): ?>
  <div class="alert alert--warning mt-2">
    <strong>El DNS no té comodí.</strong>
    Els cros que ja hi són funcionen perquè tenen el seu registre, però
    <strong>cada cros nou necessitarà que li creeu el subdomini a mà</strong> i,
    fins que no ho feu, el seu web no existirà per a ningú.
    <div class="mt-1">Al DNS del domini, afegiu-hi:
      <code class="mono"><?= e((string) ($dnsRecord ?? '')) ?></code>
    </div>
  </div>
<?php endif; ?>

<?php if (!empty($dns['missing']) || !empty($dns['elsewhere']) || ($dns['error'] ?? '') !== ''): ?>
  <div class="alert alert--error mt-2">
    <?php if (($dns['error'] ?? '') !== ''): ?>
      <strong>El DNS no respon com hauria:</strong> <?= e((string) $dns['error']) ?>
    <?php endif; ?>
    <?php if (!empty($dns['missing'])): ?>
      <div><strong>Adreces que no existeixen al DNS:</strong> <?= e(implode(', ', $dns['missing'])) ?>.
        Qui hi vagi es trobarà que el web no existeix.</div>
    <?php endif; ?>
    <?php if (!empty($dns['elsewhere'])): ?>
      <div><strong>Adreces que apunten a un altre servidor:</strong> <?= e(implode(', ', $dns['elsewhere'])) ?>.
        Sol ser un registre que s'ha quedat d'abans.</div>
    <?php endif; ?>
  </div>
<?php endif; ?>

<?php if (($certificateRenewal['resultat'] ?? '') === 'error'): ?>
  <div class="alert alert--error mt-2">
    <strong>L'última renovació automàtica del certificat va fallar</strong>
    (<?= e(substr((string) $certificateRenewal['quan'], 0, 16)) ?>).
    <?php if (($certificateRenewal['detall'] ?? '') !== ''): ?>
      <div class="mt-1 text-soft" style="font-size:.9rem"><?= e($certificateRenewal['detall']) ?></div>
    <?php endif; ?>
  </div>
<?php endif; ?>

<?php if (!empty($certificate['uncovered'])): ?>
  <div class="alert alert--warning mt-2">
    <strong><?= count($certificate['uncovered']) === 1 ? 'Un web no és al certificat' : 'Hi ha webs que no són al certificat' ?>:</strong>
    <?= e(implode(', ', $certificate['uncovered'])) ?>.
    Fins que no hi siguin, qui hi entri veurà un avís de seguretat.
    <div class="mt-1">Al servidor, com a root:
      <code class="mono"><?= e((string) ($certificateCommand ?? '')) ?></code>
    </div>
  </div>
<?php endif; ?>

<?php if (!empty($mailoutStale)): ?>
  <div class="alert alert--warning mt-2">
    <strong>Hi ha enviaments esperant el cron:</strong>
    <?= ($mailoutTick ?? '') === ''
        ? 'la feina dels enviaments no ha passat mai,'
        : 'la feina dels enviaments no passa des del ' . e(dt((string) $mailoutTick)) . ',' ?>
    i els correus programats o a mig enviar no surten. Per arreglar-ho, root ha d'executar una vegada al
    servidor <code><?= e(\Cros\Platform\Mailout::cronCommand()) ?></code>. Mentrestant, es poden enviar a mà
    des de cada <a href="<?= e(url('/enviaments')) ?>">enviament</a>.
  </div>
<?php endif; ?>

<?php if ($unsaved && (int) $stats['instances'] > 0): ?>
  <?php
  // Dues coses molt diferents: que el cron no passi, o que passi però la
  // còpia d'alguna instància falli. Cadascuna s'arregla d'una altra manera.
  $cronPassa = !empty($backupRun) && strtotime((string) $backupRun) > time() - 86400 * 2;
  ?>
  <div class="alert alert--warning mt-2">
    <strong><?= count($unsaved) === 1 ? 'Una instància fa dies que no es copia' : count($unsaved) . ' instàncies fa dies que no es copien' ?>:</strong>
    <?php if ($cronPassa): ?>
      la feina de les còpies sí que passa (l'última, <?= e(dt((string) $backupRun)) ?>), però la d'aquestes falla:
      <ul style="margin:.4rem 0 .2rem 1.2rem">
        <?php foreach ($unsaved as $instance): ?>
          <li>
            <a href="<?= e(url('/instancies/' . (int) $instance['id'])) ?>"><strong><?= e($instance['slug']) ?></strong></a>:
            <?= $instance['backup_error'] !== '' ? e($instance['backup_error']) : 'no ha dit per què; proveu-ne una a mà des de la seva fitxa.' ?>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <?= e(implode(', ', array_column($unsaved, 'slug'))) ?>.
      <?= empty($backupRun)
          ? 'La feina de les còpies no ha passat mai:'
          : 'La feina de les còpies no passa des del ' . e(dt((string) $backupRun)) . ':' ?>
      el cron del servidor ha de fer <code>php tools/platform.php copies</code> cada nit.
      Per posar-hi totes les feines, com a root: <code><?= e(\Cros\Platform\Mailout::cronCommand()) ?></code>.
    <?php endif; ?>
  </div>
<?php endif; ?>

<?php if ((int) $stats['outdated'] > 0): ?>
  <div class="alert alert--warning mt-2 flex-between">
    <span>
      <strong><?= (int) $stats['outdated'] === 1 ? 'Una instància' : (int) $stats['outdated'] . ' instàncies' ?></strong>
      no <?= (int) $stats['outdated'] === 1 ? 'té' : 'tenen' ?> la versió <?= e(app_version()) ?>.
    </span>
    <a class="btn btn--sm" href="<?= e(url('/instancies')) ?>">Actualitzar-les</a>
  </div>
<?php endif; ?>

<?php if ($requests): ?>
  <div class="panel mt-2">
    <div class="panel__head">
      <h2>Sol·licituds pendents</h2>
      <a class="btn btn--ghost btn--sm spacer" href="<?= e(url('/sollicituds')) ?>">Veure-les totes</a>
    </div>
    <div class="panel__body table-wrap">
      <table class="admin-table">
        <thead><tr><th>Codi</th><th>Entitat</th><th>Població</th><th>Contacte</th><th>Rebuda</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($requests as $request): ?>
          <tr>
            <td><strong><?= e($request['code']) ?></strong></td>
            <td><?= e($request['entity']) ?></td>
            <td><?= e($request['town'] ?? '—') ?></td>
            <td><?= e($request['contact_name']) ?><br><small class="text-soft"><?= e($request['contact_email']) ?></small></td>
            <td><?= e(ca_date(substr((string) $request['created_at'], 0, 10))) ?></td>
            <td class="text-right"><a class="btn btn--ghost btn--sm" href="<?= e(url('/sollicituds/' . (int) $request['id'])) ?>">Obrir</a></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php else: ?>
  <div class="alert alert--success mt-2">No hi ha cap sol·licitud pendent.</div>
<?php endif; ?>

<div class="panel mt-2">
  <div class="panel__head">
    <h2>Properes curses</h2>
    <a class="btn btn--ghost btn--sm spacer" href="<?= e(url('/instancies')) ?>">Totes les instàncies</a>
  </div>
  <div class="panel__body table-wrap">
    <?php if (!$upcoming): ?>
      <p class="text-soft" style="margin:0">Cap cursa amb data futura, de moment.</p>
    <?php else: ?>
      <table class="admin-table">
        <thead><tr><th>Cros</th><th>Adreça</th><th>Data</th><th>Inscrits</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($upcoming as $row): ?>
          <tr>
            <td><strong><?= e($row['site_name']) ?></strong><?php if ($row['town']): ?><br><small class="text-soft"><?= e($row['town']) ?></small><?php endif; ?></td>
            <td><code><?= e($row['slug']) ?></code></td>
            <td><?= e(ca_date((string) $row['event_date'])) ?></td>
            <td><?= (int) $row['registrations'] ?></td>
            <td class="text-right"><a class="btn btn--ghost btn--sm" href="<?= e(url('/instancies/' . (int) $row['id'])) ?>">Fitxa</a></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>

<div class="panel mt-2">
  <div class="panel__head">
    <h2>Últimes instàncies</h2>
    <a class="btn btn--sm spacer" href="<?= e(url('/instancies/nova')) ?>">Nova instància</a>
  </div>
  <div class="panel__body table-wrap">
    <?php if (!$instances): ?>
      <p class="text-soft" style="margin:0">Encara no hi ha cap instància. La primera es crea des de «Nova instància».</p>
    <?php else: ?>
      <table class="admin-table">
        <thead><tr><th>Cros</th><th>Adreça</th><th>Estat</th><th>Creada</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($instances as $row): ?>
          <tr>
            <td><strong><?= e($row['site_name']) ?></strong></td>
            <td><code><?= e($row['slug']) ?></code></td>
            <td><span class="badge badge--<?= e(Instance::tone((string) $row['status'])) ?>"><?= e(Instance::label((string) $row['status'])) ?></span></td>
            <td><?= e(ca_date(substr((string) $row['created_at'], 0, 10))) ?></td>
            <td class="text-right"><a class="btn btn--ghost btn--sm" href="<?= e(url('/instancies/' . (int) $row['id'])) ?>">Fitxa</a></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>
