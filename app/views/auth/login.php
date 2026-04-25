<main class="container auth-shell">
    <div class="row" style="width:100%">
        <div class="col s12 m8 offset-m2 l5 offset-l3">
            <div class="card portal-card">
                <div class="card-content">
                    <span class="card-title">Client Portal Login</span>
                    <p class="helper-copy">Use your company portal credentials to continue.</p>
                    <form method="post" action="<?= e(url('login')) ?>">
                        <?= csrf_field() ?>
                        <div class="input-field">
                            <i class="material-icons prefix">email</i>
                            <input id="email" type="email" name="email" required>
                            <label for="email">Email</label>
                        </div>
                        <div class="input-field">
                            <i class="material-icons prefix">lock</i>
                            <input id="password" type="password" name="password" required>
                            <label for="password">Password</label>
                        </div>
                        <button class="btn waves-effect waves-light blue-grey darken-3" type="submit">
                            Login <i class="material-icons right">login</i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

