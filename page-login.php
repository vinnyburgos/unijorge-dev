<?php // Template Name: Login ?>
<?php include 'header-students.php'; ?>
<?php
$pathToImages = get_template_directory_uri() . '/dist/images/'; 
?>
<div class="login-page">
    <div class="login-wrapper">
        <form method="POST" class="login-form">
            <div class="login-header">
                <h4><?= get_the_title(); ?></h4>
                <?= apply_filters( 'the_content', get_the_content()) ?>
            </div>
            <fieldset>
                <input placeholder="Login" id="txtnumero_matricula" type="text" autocomplete="off">
                <!-- <label>Login</label> -->
            </fieldset>
            <fieldset>
                <input placeholder="Senha" id="txtsenha_tac" type="password" autocomplete="off">
                <!-- <label>Senha</label> -->
            </fieldset>
            <label class="checkbox" for="lembrarme">
                <input type="checkbox" id="lembrarme" name="rememberme"> 
                <span>Lembrar-me</span>
            </label>
            <input class="button" id="EntrarPA" type="submit" value="Entrar no Portal Acadêmico"/>
            <input class="button" id="EntrarAva" type="submit" value="Entrar no AVA" />
            <a href="https://portal.unijorge.edu.br/lyceump/loginnew/Default.aspx">Esqueceu a senha?</a>
        </form>
    </div>
</div>
<div class="login-footer">
    <p>Copyright 2022</p>
</div>
<style>
    .login-page {
        width: 100%;
        min-height: calc(100vh - 150px);
        display: flex;
        flex-direction: column;
        align-content: center;
        align-items: center;
        justify-content: center;
        justify-items: center;
        background: url("<?= $pathToImages ?>login-default-background.png") top center no-repeat;
        background-color: #01497E;
        background-size: cover;
        overflow: hidden;
    }
    .login-wrapper {
        max-width: 1440px;
        width: 100%;
        display: flex;
        justify-content: flex-start;
        padding: 0 25px;
    }
    .login-header {
        padding-bottom: 55px;
        z-index: 10;

    }
    .login-header h4 {
        border-bottom: 2px solid #707070;
        padding-bottom: 3px;
        color: #014C84;
        font-size: 50px;
        line-height: 1em;
        text-transform: uppercase;
        margin: 0 0 16px;
    }
    .login-header p {
        font-size: 18px;
        line-height: 1.2em;
        color: #707070;
    }
    .login-form {
        display: flex;
        flex-direction: column;
        max-width: 506px;
        width: 100%;
        padding: 0 35px;
        position: relative;
    }
    .login-form:before{
        display: block;
        content: '';
        position: absolute;
        top: 50%;
        right: 0;
        min-height: 100vh;
        width: 50vw;
        z-index: 0;
        background: #fff;
        transform: translateY(-50%);
    }
    .login-form .checkbox {
        margin-bottom: 20px;
        position: relative;
        z-index: 10;
    }
    .login-form .checkbox input {
        visibility: hidden;
        height: 14px;
        width: 14px;
        display: block;
        position: absolute;
        top: 0;
        left: 0;
    }
    .login-form .checkbox span {
        position: relative;
        padding-left: 20px;
        color: #707070;
    }
    .login-form .checkbox span:after,
    .login-form .checkbox span:before {
        display: block;
        content: '';
        width: 14px;
        height: 14px;
        position: absolute;
        top: 0;
        left: 0;
    }
    .login-form .checkbox span:before {
        border: 1px solid #707070;
        border-radius: 2px;
    }
    .login-form .checkbox  span:after {
        top: 8px;
        left: 8px;
        transform: translate(-50%, -50%);
        background: #fff;
        transition: background .4s ease;
    }
    .login-form .checkbox input:checked + span:after {
        background: #707070;
    }
    .login-form fieldset {
        border: none;
        position: relative;
        width: 100%;
        margin-bottom: 20px;
        z-index: 10;
    }
    .login-form fieldset label {
        position: absolute;
        top: 50%;
        left: 0;
        transform: translateY(-50%);
        padding: 0 20px;
    }
    .login-form fieldset input {
        border: 1px solid #707070;
        width: 100%;
        height: 48px;
        border-radius: 2px;
        color: #707070;
    }
    .login-form fieldset input:focus+label {
    }

    .login-form input[type="submit"] {
        display: block;
        width: 100%;
        text-align: center;
        border: 0;
        background: #29BFCB;
        color: #fff;
        border-radius: 0;
        transition: background .4s ease;
        padding-left: 0;
        padding-right: 0;
        margin-bottom: 20px;
        text-transform: uppercase;
        cursor: pointer;
        z-index: 10;

    }
    .login-form input[type="submit"]:hover {
        background: #24A8B3;
    }
    .login-form a {
        text-align: center;
        color: #707070;
        text-decoration: underline;
        z-index: 10;
    }
    .login-footer {
        display: flex;
        justify-content: center;
        justify-items: center;
        align-content: center;
        align-items: center;
        background: #014C84;
        border-top: 2px solid #89D0C8;
        height: 50px;    
    }
    .login-footer p {
        color: #fff;
    }
    body {
        padding: 0;
    }
    @media screen and (max-width: 768px) {
        .login-page {
            background: url("<?= $pathToImages ?>login-default-background-mobile.png") top center no-repeat;
            background-color: #01497E;
            background-size: cover;
        }
        .login-form:before {
            display: none;
        }
        .login-page {
            width: 100%;
            min-height: calc(100vh - 50px);
        }
        .login-wrapper {
            justify-content: center;
        }
        .login-form {
            background: #fff;
            padding: 27px 20px 17px;
            border-radius: 3px;
        }
        .login-header {
            display: flex;
            padding-bottom: 15px;
            justify-content: center;
            justify-items: center;
            flex-direction: column;
        }
        .login-header p,
        .login-header h4 {
            text-align: center;
        }
        .login-header h4 {
            font-size: 33px;
            display: inline-block;
            padding:  0 28px;
            margin: 0 auto 15px;
        }
    }
</style>
<script>
	window.addEventListener("load", function(){
		var form = document.getElementsByTagName("form")[0];
        if (form) {
            var PA = document.getElementById("EntrarPA");
            var AVA = document.getElementById("EntrarAva");
            var inputPA = document.getElementById("txtnumero_matricula")
            var senhaPA = document.getElementById("txtsenha_tac")
            PA.addEventListener('click', (event)=>{
                event.preventDefault();
                inputPA.setAttribute('name','txtnumero_matricula')
                senhaPA.setAttribute('name','txtsenha_tac')
                form.setAttribute("action", "https://online.unijorge.edu.br/LoginPortal/LoginPortalAcesso");
                form.submit();
            })
            
            AVA.addEventListener('click', (event)=>{
                event.preventDefault();
                // var form = document.getElementsByTagName("form")[0];
                inputPA.setAttribute('name','login')
                senhaPA.setAttribute('name','senha')
                form.setAttribute("action", "https://web.unijorge.edu.br/Canvas/Default.aspx");
                form.submit();
            })
        }
	})
</script>