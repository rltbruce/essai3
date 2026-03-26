<section class="content-header">
    <h1>
        <?= trans('title_dashboard'); ?> &nbsp;&nbsp;&nbsp;&nbsp;
        <span style='color:blue; font-size:18px;'>"<?=trans('standard'); ?></span>
    </h1>
    <h1>
        <span style='color:green;'><?= $this->session->flashdata("status_msg") ? $this->session->flashdata("status_msg")["msg"] : ""; ?></span>
    </h1>
</section>