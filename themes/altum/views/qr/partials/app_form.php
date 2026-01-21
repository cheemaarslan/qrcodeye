<?php defined('ALTUMCODE') || die() ?>

<div>

    <div class="form-group" data-type="app" data-url>
        <label for="app_store_url"><i class="fa fa-fw fa-link fa-sm mr-1"></i> <?= l('qr_codes.input.app_store_url') ?></label>
        <input type="url" id="app_store_url" name="app_store_url" class="form-control" value="" maxlength="<?= $data->qr_code_settings['type']['app']['app_store_url']['max_length'] ?>" required="required" data-reload-qr-code />
    </div>
    <div class="form-group" data-type="app" data-url>
        <label for="play_store_url"><i class="fa fa-fw fa-link fa-sm mr-1"></i> <?= l('qr_codes.input.play_store_url') ?></label>
        <input type="url" id="play_store_url" name="play_store_url" class="form-control" value="" maxlength="<?= $data->qr_code_settings['type']['app']['play_store_url']['max_length'] ?>" required="required" data-reload-qr-code />
    </div>

    <input type="hidden" id="multiapp_qr_code" name="multiapp_qr_code" value="<?php echo $data->multiapp_qr_code; ?>" />

</div>
