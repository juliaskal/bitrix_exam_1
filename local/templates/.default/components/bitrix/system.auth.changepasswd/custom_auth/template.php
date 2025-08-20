<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

      <!-- CHANGEPASSWD FORM -->
      <div class="row justify-content-center">
        <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">
          <div class="card mb-3">
            <div class="card-body">
              <div class="pt-4 pb-2">
                <p class="small"><!--AUTH_RESULT--></p>
              </div>
              <form
                class="row g-3 needs-validation" novalidate method="post" action="#" name="bform">


                <div class="col-12">
                  <label class="form-label">Логин</label>
                  <div class="input-group has-validation">
                    <input class="form-control" required type="text" name="USER_LOGIN" maxlength="50" value="" />
                    <div class="invalid-feedback">Заполните логин</div>
                  </div>
                </div>
                <div class="col-12">
                  <label class="form-label">Контрольная строка</label>
                  <div class="input-group has-validation">
                    <input class="form-control" required type="text" name="USER_CHECKWORD" maxlength="50" value="" />
                    <div class="invalid-feedback">Заполните контрольную строку</div>
                  </div>
                </div>
                <div class="col-12">
                  <label class="form-label">Новый пароль</label>
                  <div class="input-group has-validation">
                    <input class="form-control" required type="password" name="USER_PASSWORD" maxlength="255" value="" />
                    <div class="invalid-feedback">Заполните новый пароль</div>
                  </div>
                </div>
                <div class="col-12">
                  <label class="form-label">Подтверждение пароля</label>
                  <div class="input-group has-validation">
                    <input class="form-control" type="password" required name="USER_CONFIRM_PASSWORD" maxlength="255" value=""/>
                    <div class="invalid-feedback">Заполните подтверждение пароля</div>
                  </div>
                </div>

                <!-- IF USED CAPTCHA -->
                <div class="col-12">
                  <label class="form-label">Код на картинке
                  </label>
                  <div class="input-group has-validation">
                    <input required class="form-control" type="text" name="captcha_word" maxlength="50"  />
                    <div class="invalid-feedback">Заполните код</div>
                  </div>
                </div>
                <div class="col-12">
                  <input type="hidden" name="captcha_sid" value="" /> <!-- CAPTCHA_CODE -->
                  <img src="" width="180" height="40" alt="CAPTCHA" /> <!-- IMG CAPTCHA_CODE -->
                </div>
                <!-- END CAPTCHA -->


                <div class="col-12">
                  <button class="btn btn-primary w-100" type="submit" name="change_pwd" value="Изменить пароль">Изменить пароль</button>
                </div>

                <div class="col-12">
                  <p class="small"></p>  <!-- GROUP_POLICY / PASSWORD_REQUIREMENTS-->
                </div>

                <div class="field">
                  <p class="small"><a href=""><b>Авторизация</b></a></p>  <!-- AUTH_URL -->
                </div>
