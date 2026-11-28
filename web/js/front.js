window.loaderStyle = $('#loader').attr('style');

function enhancePasswordVisibility(root) {
    var $root = $(root || document);
    $root.find('input.show_password').add($root.filter('input.show_password')).each(function () {
        $(this).closest('label').addClass('password-visibility-source').attr('aria-hidden', 'true');
    });
    var $passwords = $root.find('input[type="password"]').add($root.filter('input[type="password"]'));

    $passwords.each(function () {
        var $password = $(this);
        if ($password.data('eye-toggle-ready')) return;
        var adminField = $password.closest('.cont_global_admin, body.admin').length > 0;
        var inlineField = $password.closest('.form-group.form-inline').length > 0;
        var inlineFieldWidth = inlineField ? $password.outerWidth() : 0;

        $password.closest('form').find('input.show_password').each(function () {
            $(this).closest('label').addClass('password-visibility-source').attr('aria-hidden', 'true');
        });
        $password.data('eye-toggle-ready', true);
        $password.wrap('<span class="password-visibility-field"></span>');
        var $wrapper = $password.parent('.password-visibility-field');
        $wrapper.css({ display: inlineField ? 'inline-block' : 'block', position: 'relative', width: inlineField && inlineFieldWidth > 0 ? inlineFieldWidth + 'px' : '100%', verticalAlign: 'middle' });
        $password.css('padding-right', '46px');
        if (inlineField && inlineFieldWidth > 0) {
            $password.css({ display: 'block', width: '100%' });
        }
        var $toggle = $('<button type="button" class="password-visibility-toggle" aria-label="Mostrar contraseña" aria-pressed="false" title="Mostrar contraseña"></button>');
        $toggle.css({ position: 'absolute', top: adminField ? 'calc(50% + 25px)' : '50%', right: '8px', transform: 'translateY(-50%)', width: '36px', height: '36px', minHeight: '36px', margin: 0, padding: '7px', border: 0, background: 'transparent', color: '#68727d', cursor: 'pointer', zIndex: 2 });

        function setVisibility(visible) {
            $password.attr('type', visible ? 'text' : 'password');
            $toggle.attr('aria-pressed', visible ? 'true' : 'false')
                .attr('aria-label', visible ? 'Ocultar contraseña' : 'Mostrar contraseña')
                .attr('title', visible ? 'Ocultar contraseña' : 'Mostrar contraseña')
                .toggleClass('is-visible', visible)
                .html(visible
                    ? '<svg aria-hidden="true" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:block;width:22px;height:22px"><path d="M3 3l18 18M10.6 10.6a2 2 0 002.8 2.8M9.9 5.2A11 11 0 0112 5c6.4 0 10 7 10 7a16 16 0 01-3.1 3.9M6.2 6.3C3.5 8.1 2 12 2 12s3.6 7 10 7a11 11 0 004.2-.8"/></svg>'
                    : '<svg aria-hidden="true" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:block;width:22px;height:22px"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>');
        }

        setVisibility(false);
        $toggle.on('click', function (event) {
            event.preventDefault();
            setVisibility($password.attr('type') === 'password');
            $password.trigger('focus');
        });
        $wrapper.append($toggle);
    });

    var $strengthFields = $root.find('form[name="users"] input[name="contrasena"], form[name="resetPassword"] input[name="contrasena"], form[name="userspass"] input[name="contrasena"]')
        .add($root.filter('input[name="contrasena"]'))
        .filter(function () {
            return $(this).closest('form').is('form[name="users"], form[name="resetPassword"], form[name="userspass"]');
        });

    $strengthFields.each(function () {
        var $password = $(this);
        if ($password.data('strength-meter-ready')) return;

        var minLength = parseInt($password.attr('minlength'), 10) || 0;
        var requiredLength = Math.max(8, minLength);
        var $meter = $('<div class="password-strength-container"><div class="password-strength" role="progressbar" aria-label="Fuerza de contraseña" aria-valuemin="0" aria-valuemax="5" aria-valuenow="0" aria-valuetext="Sin evaluar"><span data-strength-bar></span></div><small class="password-strength-label" data-strength-label></small></div>');
        var $bar = $meter.find('.password-strength');
        $password.parent('.password-visibility-field').after($meter);
        $password.data('strength-meter-ready', true);

        function updateStrength() {
            var value = $password.val() || '';
            var checks = {
                length: value.length >= requiredLength,
                uppercase: /[A-ZÁÉÍÓÚÜÑ]/.test(value),
                lowercase: /[a-záéíóúüñ]/.test(value),
                number: /[0-9]/.test(value),
                symbol: /[^A-Za-z0-9ÁÉÍÓÚÜÑáéíóúüñ]/.test(value)
            };
            var score = Object.keys(checks).filter(function (key) { return checks[key]; }).length;
            var level = score === 0 ? '' : (score <= 2 ? 'Débil' : (score === 3 ? 'Regular' : (score === 4 ? 'Fuerte' : 'Muy fuerte')));
            $bar.find('[data-strength-bar]').css('width', (score * 20) + '%');
            $bar.attr('aria-valuenow', score).attr('aria-valuetext', level || 'Sin evaluar');
            $meter.find('[data-strength-label]').text(level);
            $meter.removeClass('is-weak is-medium is-strong').addClass(score > 0 ? (score <= 2 ? 'is-weak' : (score === 3 ? 'is-medium' : 'is-strong')) : '');
        }

        $password.on('input.passwordStrength', updateStrength);
        updateStrength();
    });
}

$(window).on('load',function() {



    if($('#preloaderfullpage'))
    {
	     $('#preloaderfullpage').fadeOut('slow',function(){
            $(this).remove();
            $('body').css({'overflow':'visible'});
        });

    }

    if(isMobile())
    {
        $(".tel1").attr('href',"tel:"+$(".tel1").eq(0).text());
    }

});

$(document).ready(function(){

    enhancePasswordVisibility(document);
    if (window.MutationObserver) {
        var passwordObserver = new MutationObserver(function (changes) {
            changes.forEach(function (change) {
                Array.prototype.forEach.call(change.addedNodes, function (node) {
                    if (node.nodeType === 1) enhancePasswordVisibility(node);
                });
            });
        });
        passwordObserver.observe(document.body, { childList: true, subtree: true });
    }
    
    $("#up").hide();
    $(function () {
        $(window).scroll(function () {
            if ($(this).scrollTop() > 200) {
                $('#up').fadeIn();
            } else {
                $('#up').fadeOut();
            }
        });
        $('#up a').click(function (e) {
            e.preventDefault();
            $('body,html').animate({
                scrollTop: 0
            }, 800);
            return false;
        });
    });


    $(".hide_render_debug").click(function(e){
        e.preventDefault();
        $(this).parent().next('.content_render_debug').slideToggle()

    });
    $(".close_render_debug").click(function(e){
        e.preventDefault();
        $(this).parent().parent().remove()

    });



    $("#debug .pestanas .pestana a").click(function(e){
        e.preventDefault();
        $("#content-detalle-debug div").hide();
        $($(this).attr("href")).show();
        $("#content-detalle-debug").show();
   });




   $("form[name=users],form[name=frmContacto]").find("[placeholder]").each(function(index){

        $(this).newplaceholder();
    });

    $("form[name=users],form[name=frmContacto]").find("[placeholder]").keyup(function(){  $(this).newplaceholder();});






});
