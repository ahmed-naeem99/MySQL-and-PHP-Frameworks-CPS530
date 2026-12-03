<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lab 09 | Travel Photo Portal (FlightPHP)</title>
  <style>
    :root { --bg: #ffffff; --fg: #000000; --accent: #0044cc; }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: monospace; background: var(--bg); color: var(--fg); font-size: clamp(15px, 1.4vw, 18px); padding: 20px; }
    .site-header { border: 5px solid var(--fg); padding: 20px; margin-bottom: 20px; }
    .site-header h1 { color: var(--accent); text-decoration: underline; margin-bottom: 5px; }
    .site-header h1::before { content: "> "; }
    main { border: 3px solid var(--fg); padding: 25px; }
    .intro-box { border-bottom: 2px dashed var(--fg); padding-bottom: 18px; margin-bottom: 25px; }
    .intro-box h2 { color: var(--accent); margin-bottom: 8px; }
    .portal-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; }
    .portal-card { border: 3px solid var(--fg); padding: 18px; background: #f9f9f9; display: flex; flex-direction: column; justify-content: space-between; }
    .badge { display: inline-block; background: var(--fg); color: var(--bg); padding: 3px 8px; font-weight: bold; margin-bottom: 10px; width: fit-content; }
    .portal-card h3 { color: var(--accent); margin-bottom: 8px; }
    .portal-card p { margin-bottom: 16px; line-height: 1.4; }
    .portal-btn { display: inline-block; text-align: center; padding: 10px 14px; border: 2px solid var(--accent); color: var(--accent); text-decoration: none; font-weight: bold; background: var(--bg); }
    .portal-btn:hover { background: var(--accent); color: var(--bg); }
    .site-footer { border-top: 5px solid var(--fg); padding: 15px 0; margin-top: 20px; text-align: right; font-weight: bold; }
  </style>
</head>
<body>
  <header class="site-header">
    <h1>Lab09_TravelPortal</h1>
    <p>Unified PHP & MySQL Application Portal — Powered by FlightPHP</p>
  </header>
  <main>
    <section class="intro-box">
      <h2>Welcome to the Travel Photo Archive</h2>
      <p>This portal serves as the entry point for Lab 09/10, connecting a FlightPHP framework landing page to five procedural PHP and MySQL sub-applications hosted on TMU's webdev server.</p>
    </section>
    <section class="portal-grid">
      <?php foreach ($tasks as $task): ?>
        <article class="portal-card">
          <div>
            <span class="badge"><?php echo htmlspecialchars($task['code']); ?></span>
            <h3><?php echo htmlspecialchars($task['title']); ?></h3>
            <p><?php echo htmlspecialchars($task['desc']); ?></p>
          </div>
          <a href="<?php echo htmlspecialchars($task['url']); ?>" class="portal-btn">Open <?php echo htmlspecialchars($task['code']); ?> &rarr;</a>
        </article>
      <?php endforeach; ?>
    </section>
  </main>
  <footer class="site-footer">
    <p>&copy; 2026 Ahmed Naeem. Lab 09/10 (FlightPHP).</p>
  </footer>
</body>
</html>
