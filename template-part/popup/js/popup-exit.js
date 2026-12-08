// popup-exit.js v2.2
// Unijorge: um único controlador para preview, exit intent, fechamento e cupom.

(function () {
  'use strict';

  function initPopup() {
    var popup = document.getElementById('exit-popup');
    if (!popup) return;

    var config = window.PopupConfig || {};
    var IS_PREVIEW = config.modoPreview === true;
    var EXPIRATION_MINUTES = parseInt(config.intervaloMinutos, 10) || 10;
    // var COUPON_CODE = String(config.couponCode || 'DOZEDOZE5S');
    var COUPON_CODE = 'DOZEDOZE5S';
    var STORAGE_KEY = 'uj_exit_popup_last_shown_v1';

    var dialog = popup.querySelector('.uvapop__dialog');
    var closeBtn = popup.querySelector('.uvapop__close');
    var couponButton = popup.querySelector('.uvapop__coupon');

    var hasShownThisPage = false;
    var previousHtmlOverflow = '';
    var previousBodyOverflow = '';

    function readLastShown() {
      try {
        var value = localStorage.getItem(STORAGE_KEY);
        return value ? parseInt(value, 10) : 0;
      } catch (error) {
        return 0;
      }
    }

    function canShowPopup() {
      var lastShown = readLastShown();
      if (!lastShown) return true;

      var diffMinutes = (Date.now() - lastShown) / 60000;
      return diffMinutes >= EXPIRATION_MINUTES;
    }

    function markPopupAsShown() {
      try {
        localStorage.setItem(STORAGE_KEY, String(Date.now()));
      } catch (error) {
        // O popup continua funcional mesmo sem acesso ao localStorage.
      }
    }

    function lockScroll() {
      previousHtmlOverflow = document.documentElement.style.overflow;
      previousBodyOverflow = document.body.style.overflow;

      document.documentElement.style.overflow = 'hidden';
      document.body.style.overflow = 'hidden';
    }

    function unlockScroll() {
      document.documentElement.style.overflow = previousHtmlOverflow;
      document.body.style.overflow = previousBodyOverflow;
    }

    function showPopup(force) {
      force = force === true;

      if (!IS_PREVIEW && !force) {
        if (hasShownThisPage || !canShowPopup()) {
          return;
        }

        hasShownThisPage = true;
        markPopupAsShown();
        document.removeEventListener('mouseout', exitIntentHandler);
      }

      popup.classList.add('is-visible');
      popup.setAttribute('aria-hidden', 'false');
      lockScroll();

      if (dialog) {
        window.setTimeout(function () {
          try {
            dialog.focus({ preventScroll: true });
          } catch (error) {
            dialog.focus();
          }
        }, 50);
      }
    }

    function closePopup() {
      popup.classList.remove('is-visible');
      popup.setAttribute('aria-hidden', 'true');
      unlockScroll();
    }

    function exitIntentHandler(event) {
      var leavingTop =
        event.clientY <= 0 ||
        (!event.relatedTarget && event.clientY < 10);

      if (!leavingTop) return;

      showPopup(IS_PREVIEW);
    }

    async function copyCoupon() {
      var copied = false;

      try {
        if (navigator.clipboard && window.isSecureContext) {
          await navigator.clipboard.writeText(COUPON_CODE);
          copied = true;
        }
      } catch (error) {
        copied = false;
      }

      if (!copied) {
        try {
          var textarea = document.createElement('textarea');
          textarea.value = COUPON_CODE;
          textarea.setAttribute('readonly', '');
          textarea.style.position = 'fixed';
          textarea.style.left = '-9999px';
          textarea.style.top = '0';
          textarea.style.width = '1px';
          textarea.style.height = '1px';
          textarea.style.opacity = '0';

          document.body.appendChild(textarea);
          textarea.focus();
          textarea.select();
          textarea.setSelectionRange(0, textarea.value.length);

          copied = document.execCommand('copy');
          textarea.remove();
        } catch (error) {
          copied = false;
        }
      }

      if (couponButton) {
        couponButton.classList.add('is-copied');

        window.setTimeout(function () {
          couponButton.classList.remove('is-copied');
        }, 1800);
      }

      if (!copied && window.console && console.warn) {
        console.warn('Não foi possível copiar automaticamente o cupom.');
      }

      return copied;
    }

    function createPreviewBar() {
      if (!IS_PREVIEW) return;

      var bar = document.createElement('div');
      bar.className = 'ujpop-preview-bar';
      bar.innerHTML =
        '<span>👁 <strong>Pré-visualização</strong> — ' +
        'mova o mouse para fora da janela pelo topo ou use o botão.</span>' +
        '<button type="button" class="ujpop-preview-open">Abrir popup</button>';

      document.body.appendChild(bar);

      var openBtn = bar.querySelector('.ujpop-preview-open');
      if (openBtn) {
        openBtn.addEventListener('click', function () {
          showPopup(true);
        });
      }
    }

    document.addEventListener('mouseout', exitIntentHandler);

    if (closeBtn) {
      closeBtn.addEventListener('click', closePopup);
    }

    popup.addEventListener('click', function (event) {
      if (event.target === popup) {
        closePopup();
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && popup.classList.contains('is-visible')) {
        closePopup();
      }
    });

    if (couponButton) {
      couponButton.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();
        copyCoupon();
      });
    }

    createPreviewBar();

    // API de apoio para QA/debug.
    window.UJPopup = {
      open: function () {
        showPopup(true);
      },
      close: closePopup,
      reset: function () {
        try {
          localStorage.removeItem(STORAGE_KEY);
        } catch (error) {
          // Sem ação.
        }

        hasShownThisPage = false;
        closePopup();

        document.removeEventListener('mouseout', exitIntentHandler);
        document.addEventListener('mouseout', exitIntentHandler);
      },
      hasSeenRecently: function () {
        return !canShowPopup();
      },
      copyCoupon: copyCoupon
    };

    if (window.location.hostname !== 'www.unijorge.edu.br') {
      window.openExitPopup = function () {
        showPopup(true);
      };
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPopup, { once: true });
  } else {
    initPopup();
  }
})();

(function() {

        'use strict';


        /* =========================================================
           CONFIGURAÇÃO
        ========================================================= */

        const STORAGE_KEY =
            'uj_exit_popup_99_v1';


        const COUPON_CODE =
            'DOZEDOZE5S';


        /* =========================================================
           ELEMENTOS
        ========================================================= */

        const popup =
            document.getElementById('exit-popup');


        if (!popup) {

            return;

        }


        const dialog =
            popup.querySelector('.uvapop__dialog');


        const couponButton =
            document.getElementById('uj-coupon');


        const ctaButton =
            document.getElementById('uj-cta');


        let popupShown = false;


        /* =========================================================
           LOCAL STORAGE
        ========================================================= */

        function hasSeenPopup() {

            try {

                return (
                    localStorage.getItem(STORAGE_KEY) === '1'
                );

            } catch (error) {

                return false;

            }

        }


        function markPopupAsSeen() {

            try {

                localStorage.setItem(
                    STORAGE_KEY,
                    '1'
                );

            } catch (error) {

            }

        }


        /* =========================================================
           ABRIR
        ========================================================= */

        function openPopup(force = false) {

            if (!force) {

                if (
                    popupShown ||
                    hasSeenPopup()
                ) {

                    return;

                }

            }


            popupShown = true;


            if (!force) {

                markPopupAsSeen();

            }


            popup.classList.add(
                'is-visible'
            );


            popup.setAttribute(
                'aria-hidden',
                'false'
            );


            document.documentElement.style.overflow =
                'hidden';

            document.body.style.overflow =
                'hidden';


            if (dialog) {

                setTimeout(function() {

                    try {

                        dialog.focus({
                            preventScroll: true
                        });

                    } catch (error) {

                        dialog.focus();

                    }

                }, 50);

            }

        }


        /* =========================================================
           FECHAR
        ========================================================= */

        function closePopup() {

            popup.classList.remove(
                'is-visible'
            );


            popup.setAttribute(
                'aria-hidden',
                'true'
            );


            document.documentElement.style.overflow =
                '';

            document.body.style.overflow =
                '';

        }


        /* =========================================================
           COPIAR CUPOM
        ========================================================= */

        async function copyCoupon() {

            let copied = false;


            try {

                if (
                    navigator.clipboard &&
                    window.isSecureContext
                ) {

                    await navigator.clipboard.writeText(
                        COUPON_CODE
                    );

                    copied = true;

                }

            } catch (error) {

                copied = false;

            }


            if (!copied) {

                try {

                    const textarea =
                        document.createElement('textarea');


                    textarea.value =
                        COUPON_CODE;


                    textarea.setAttribute(
                        'readonly',
                        ''
                    );


                    textarea.style.position =
                        'fixed';

                    textarea.style.left =
                        '-9999px';

                    textarea.style.top =
                        '0';

                    textarea.style.width =
                        '1px';

                    textarea.style.height =
                        '1px';

                    textarea.style.opacity =
                        '0';


                    document.body.appendChild(
                        textarea
                    );


                    textarea.focus();

                    textarea.select();


                    textarea.setSelectionRange(
                        0,
                        textarea.value.length
                    );


                    copied =
                        document.execCommand(
                            'copy'
                        );


                    textarea.remove();

                } catch (error) {

                    copied = false;

                }

            }


            if (couponButton) {

                couponButton.classList.add(
                    'is-copied'
                );


                setTimeout(function() {

                    couponButton.classList.remove(
                        'is-copied'
                    );

                }, 1800);

            }


            if (!copied) {

                console.warn(
                    'Não foi possível copiar automaticamente. Cupom:',
                    COUPON_CODE
                );

            }

        }


        /* =========================================================
           CLIQUE CUPOM
        ========================================================= */

        if (couponButton) {

            couponButton.addEventListener(
                'click',
                function(event) {

                    event.preventDefault();

                    event.stopPropagation();

                    copyCoupon();

                }
            );

        }


        /* =========================================================
           CLIQUE FORA
        ========================================================= */

        popup.addEventListener(
            'click',
            function(event) {

                if (
                    event.target === popup
                ) {

                    closePopup();

                }

            }
        );


        /* =========================================================
           ESC
        ========================================================= */

        document.addEventListener(
            'keydown',
            function(event) {

                if (
                    event.key === 'Escape' &&
                    popup.classList.contains(
                        'is-visible'
                    )
                ) {

                    closePopup();

                }

            }
        );


        /* =========================================================
           EXIT INTENT
        ========================================================= */

        document.addEventListener(
            'mouseleave',
            function(event) {

                if (
                    event.clientY > 0
                ) {

                    return;

                }


                if (popupShown) {

                    return;

                }


                if (hasSeenPopup()) {

                    return;

                }


                openPopup();

            }
        );


        window.UJPopup99 = {

            open: function() {

                openPopup(true);

            },


            close: function() {

                closePopup();

            },


            reset: function() {

                try {

                    localStorage.removeItem(
                        STORAGE_KEY
                    );

                } catch (error) {

                }


                popupShown = false;

                closePopup();


                console.log(
                    'Popup Unijorge 9.9 liberado novamente.'
                );

            },


            hasSeen: function() {

                return hasSeenPopup();

            },


            copyCoupon: function() {

                return copyCoupon();

            }

        };


    })();