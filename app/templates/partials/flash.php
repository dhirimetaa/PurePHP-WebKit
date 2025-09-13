<?php
if (!empty($_SESSION['flash'])) {
    echo '<div class="flash">' . $_SESSION['flash'] . '</div>';
    unset($_SESSION['flash']);
}
