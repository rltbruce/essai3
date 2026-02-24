<section class="content-header">
    <h1>
        <?php echo trans('dashboard'); ?>
        <?php if ($this->session->flashdata("status_msg") != null) {
            echo "<span style='color:green;'>" . $this->session->flashdata("status_msg")["msg"] . "</span>";
        } ?>
        <!-- Msg si PJ ET RIB non anvoyer ajouter by Bruce 12112021 -->
        <?php if ($this->session->flashdata("status_file_msg") != null) {
            if (isset($this->session->flashdata("status_file_msg")["msg_rib"])) {
                echo "<span style='color:red;font-size: 15px;'>" . $this->session->flashdata("status_file_msg")["msg_rib"] . "</span>";
            }
        } ?>
        <?php if ($this->session->flashdata("status_file_msg") != null) {
            if (isset($this->session->flashdata("status_file_msg")["msg_pj"])) {
                echo "<span style='color:red;font-size: 15px;'>" . $this->session->flashdata("status_file_msg")["msg_pj"] . "</span>";
            }
        } ?>
    </h1>
</section>