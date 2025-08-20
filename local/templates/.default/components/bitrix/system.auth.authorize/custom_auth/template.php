<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<!-- AUTH FORM -->
      <div class="row justify-content-center">
        <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">
          <div class="card mb-3">
            <div class="card-body">

              <div class="pt-4 pb-2">
                <p class="text-center small">Пожалуйста, авторизуйтесь:</p>
              </div>

              <form
                class="row g-3 needs-validation" novalidate
                name="form_auth" method="post" target="_top" action="#"
              >

              <input type="hidden" name="AUTH_FORM" value="Y" />
              <input type="hidden" name="TYPE" value="AUTH" />


              <div class="col-12">
              <label for="yourUsername" class="form-label">Логин:</label>
                <div class="input-group has-validation">
                  <input
                    type="text" class="form-control" id="yourUsername" required
                    name="USER_LOGIN" maxlength="255" value=""
                  >
                  <div class="invalid-feedback">Укажите логин!</div>
                </div>
              </div>

              <div class="col-12">
                <label for="yourPassword" class="form-label">Пароль:</label>
                <input
                  class="form-control" id="yourPassword" required
                  type="password" name="USER_PASSWORD" maxlength="255" autocomplete="off"
                >
                <div class="invalid-feedback">Укажите пароль!</div>
              </div>

              <div class="col-12">
                <div class="form-check">
                  <input
                    class="form-check-input"
                    type="checkbox" id="USER_REMEMBER" name="USER_REMEMBER" value="Y"
                  >
                  <label class="form-check-label" for="USER_REMEMBER">Запомнить меня</label>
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
                <button
                  class="btn btn-primary w-100" type="submit" name="Login">Войти
                </button>
              </div>

              </noindex>
              <div class="col-12">
                <p class="small mb-0">Нет аккаунта?
                  <a href="#" rel="nofollow">
                    Зарегистрироваться
                  </a>
                </p>
              </div>
              </noindex>

              <noindex>
              <div class="col-12">
                <p class="small mb-0">
                  Забыли свой пароль?
                  <a href="#" rel="nofollow">
                    Восстановить
                  </a>
                </p>
              </div>
              </noindex>

              </form>

            </div>
          </div>


        </div>
      </div>
      <!-- END AUTH FORM -->