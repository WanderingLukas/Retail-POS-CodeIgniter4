<?php if (session()->get('isLoggedIn')): ?>

<div class="mb-3">

    <form action="<?= site_url('logout') ?>"
          method="post"
          style="display: inline-block;">

        <?= csrf_field() ?>

        <button type="submit"
                style="background-color: #dc3545;
                       color: white;
                       border: none;
                       border-radius: 5px;
                       padding: 8px 16px;
                       cursor: pointer;">
            Logout
        </button>

    </form>

    <span style="margin-left: 12px;">
        Logged in as:
        <strong><?= esc(session()->get('username')) ?></strong>
        (<?= esc(session()->get('role')) ?>)
    </span>

</div>

<?php endif; ?>
