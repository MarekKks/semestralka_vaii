<?php

/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Support\View $view */

$view->setLayout('auth');
?>

<header class="container-fluid d-flex justify-content-between align-items-center hlavna-navigacia">
    <div class="d-flex align-items-center gap-3 gap-md-4 navigacia-obalka">
        <a class="navigacia-link logo" href="<?= $link->url("home.index") ?>"> PCBuilder</a>
        <nav class="d-flex gap-2 navigacia">
            <a class="navigacia-link " href="<?= $link->url("home.index") ?>">Katalóg</a>
        </nav>
    </div>
</header>



<div class="container">
    <div class="row">
        <div class="col-sm-9 col-md-7 col-lg-5 mx-auto">
            <div class="card card-signin my-5">
                <div class="card-body">
                    <h5 class="card-title text-center">Username</h5>
                    <div class="text-center text-danger mb-3">
                        <?= e($message ?? null) ?>
                    </div>
                    <form class="form-signin" method="post" action="<?= $link->url("login") ?>">
                        <div class="form-label-group mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input name="username" type="text" id="username" class="form-control" placeholder="Username"
                                   required autofocus>
                        </div>

                        <div class="form-label-group mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input name="password" type="password" id="password" class="form-control"
                                   placeholder="Password" required>
                        </div>
                        <div class="text-center">
                            <button class="btn btn-primary" type="submit" name="submit">Log in
                            </button>
                        
                    </form>
                    <a class="btn btn-primary" type="submit" name="submit" href="<?= $link->url("home.index") ?>">
                        Back to home
                    </a>
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>
