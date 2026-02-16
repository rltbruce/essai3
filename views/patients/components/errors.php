<?php if ($this->session->flashdata('errors') != null): ?>
    <ul class="alert alert-danger">
        <?php foreach ($this->session->flashdata('errors') as $error): ?>
            <li style="list-style: none;"><?= $error ?> </li>
        <?php endforeach; ?>
    </ul>
    <?php $this->session->unset_userdata('errors'); ?>
<?php endif; ?>