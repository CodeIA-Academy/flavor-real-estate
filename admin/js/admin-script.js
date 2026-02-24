/**
 * Flavor Real Estate - Admin Scripts
 *
 * @package Flavor\RealEstate
 */

(function ($) {
    'use strict';

    /**
     * Galería de imágenes
     */
    $(document).on('click', '.flavor-re-gallery__add', function (e) {
        e.preventDefault();

        var $wrapper = $(this).closest('.flavor-re-gallery');
        var $preview = $wrapper.find('.flavor-re-gallery__preview');
        var fieldName = $(this).data('field');

        var frame = wp.media({
            title: 'Seleccionar imágenes',
            button: { text: 'Añadir a la galería' },
            multiple: true,
            library: { type: 'image' }
        });

        frame.on('select', function () {
            var attachments = frame.state().get('selection').toJSON();
            attachments.forEach(function (attachment) {
                var thumb = attachment.sizes && attachment.sizes.thumbnail
                    ? attachment.sizes.thumbnail.url
                    : attachment.url;

                $preview.append(
                    '<div class="flavor-re-gallery__item" data-id="' + attachment.id + '">' +
                    '<img src="' + thumb + '" alt="">' +
                    '<button type="button" class="flavor-re-gallery__remove">&times;</button>' +
                    '<input type="hidden" name="' + fieldName + '[]" value="' + attachment.id + '">' +
                    '</div>'
                );
            });
        });

        frame.open();
    });

    $(document).on('click', '.flavor-re-gallery__remove', function (e) {
        e.preventDefault();
        $(this).closest('.flavor-re-gallery__item').remove();
    });

    /**
     * Selector de archivo
     */
    $(document).on('click', '.flavor-re-file__select', function (e) {
        e.preventDefault();

        var $wrapper = $(this).closest('.flavor-re-file');
        var fieldId = $(this).data('field');

        var frame = wp.media({
            title: 'Seleccionar archivo',
            button: { text: 'Seleccionar' },
            multiple: false
        });

        frame.on('select', function () {
            var attachment = frame.state().get('selection').first().toJSON();
            $wrapper.find('#' + fieldId).val(attachment.id);
            $wrapper.find('.flavor-re-file__name').text(attachment.filename);
            $wrapper.find('.flavor-re-file__remove').show();
        });

        frame.open();
    });

    $(document).on('click', '.flavor-re-file__remove', function (e) {
        e.preventDefault();

        var $wrapper = $(this).closest('.flavor-re-file');
        var fieldId = $(this).data('field');

        $wrapper.find('#' + fieldId).val('');
        $wrapper.find('.flavor-re-file__name').text('');
        $(this).hide();
    });

    /**
     * Media selector para settings (logo)
     */
    $(document).on('click', '.flavor-re-media-select', function (e) {
        e.preventDefault();

        var $wrapper = $(this).closest('.flavor-re-media-field');
        var fieldId = $(this).data('field');

        var frame = wp.media({
            title: 'Seleccionar imagen',
            button: { text: 'Seleccionar' },
            multiple: false,
            library: { type: 'image' }
        });

        frame.on('select', function () {
            var attachment = frame.state().get('selection').first().toJSON();
            var thumb = attachment.sizes && attachment.sizes.thumbnail
                ? attachment.sizes.thumbnail.url
                : attachment.url;

            $wrapper.find('#' + fieldId).val(attachment.id);
            $wrapper.find('.flavor-re-media-preview').remove();
            $wrapper.prepend('<img src="' + thumb + '" class="flavor-re-media-preview" style="max-width:150px;display:block;margin-bottom:8px;">');
            $wrapper.find('.flavor-re-media-remove').show();
        });

        frame.open();
    });

    $(document).on('click', '.flavor-re-media-remove', function (e) {
        e.preventDefault();

        var $wrapper = $(this).closest('.flavor-re-media-field');
        var fieldId = $(this).data('field');

        $wrapper.find('#' + fieldId).val('');
        $wrapper.find('.flavor-re-media-preview').remove();
        $(this).hide();
    });

    /**
     * Seeder - Generar datos de prueba (progresivo por pasos)
     */
    var SeedRunner = {
        steps: [],
        currentStep: 0,
        startTime: 0,

        init: function () {
            if (typeof flavorRE === 'undefined' || !flavorRE.seedSteps) {
                return;
            }
            this.steps = flavorRE.seedSteps;
        },

        start: function () {
            this.currentStep = 0;
            this.startTime = Date.now();

            // UI: mostrar panel de progreso, ocultar botones
            $('#flavor-re-seed-actions').hide();
            $('#flavor-re-seed-panel').show();
            this.resetUI();
            this.updateStepList();
            this.runStep();
        },

        resetUI: function () {
            $('#flavor-re-progress-bar-fill').css('width', '0%');
            $('#flavor-re-progress-percent').text('0%');
            $('#flavor-re-seed-log').empty();
            $('#flavor-re-progress-status').text('Iniciando...');
            $('#flavor-re-seed-complete').hide();
        },

        updateStepList: function () {
            var $list = $('#flavor-re-step-list');
            $list.empty();

            for (var i = 0; i < this.steps.length; i++) {
                var state = 'pending';
                if (i < this.currentStep) state = 'done';
                if (i === this.currentStep) state = 'active';

                $list.append(
                    '<li class="flavor-re-step flavor-re-step--' + state + '" data-step="' + i + '">' +
                    '<span class="flavor-re-step__icon"></span>' +
                    '<span class="flavor-re-step__label">' + this.steps[i].label + '</span>' +
                    '</li>'
                );
            }
        },

        runStep: function () {
            var self = this;

            if (this.currentStep >= this.steps.length) {
                this.complete();
                return;
            }

            var step = this.steps[this.currentStep];
            var pct = Math.round((this.currentStep / this.steps.length) * 100);

            $('#flavor-re-progress-bar-fill').css('width', pct + '%');
            $('#flavor-re-progress-percent').text(pct + '%');
            $('#flavor-re-progress-status').text(step.label + '...');

            this.updateStepList();

            $.ajax({
                url: flavorRE.ajaxUrl,
                type: 'POST',
                timeout: 300000, // 5 min por paso
                data: {
                    action: 'flavor_re_seed',
                    nonce: flavorRE.nonce,
                    step: this.currentStep
                },
                success: function (response) {
                    if (response.success) {
                        self.logSuccess(step.label, response.data);
                        self.currentStep++;
                        self.runStep();
                    } else {
                        self.logError(step.label, response.data.message || 'Error desconocido');
                        self.fail();
                    }
                },
                error: function (xhr, status) {
                    var msg = status === 'timeout' ? 'Tiempo de espera agotado' : 'Error de conexión';
                    self.logError(step.label, msg);
                    self.fail();
                }
            });
        },

        logSuccess: function (label, data) {
            var $log = $('#flavor-re-seed-log');
            var $entry = $('<div class="flavor-re-log-entry flavor-re-log-entry--success"></div>');
            $entry.append('<span class="flavor-re-log-entry__icon">&#10003;</span>');
            $entry.append('<span class="flavor-re-log-entry__text">' + data.message + '</span>');

            // Mostrar detalles (nombres de agentes/propiedades)
            if (data.details && data.details.length) {
                var $details = $('<ul class="flavor-re-log-entry__details"></ul>');
                for (var i = 0; i < data.details.length; i++) {
                    $details.append('<li>' + data.details[i] + '</li>');
                }
                $entry.append($details);
            }

            $log.append($entry);
            $log.scrollTop($log[0].scrollHeight);
        },

        logError: function (label, message) {
            var $log = $('#flavor-re-seed-log');
            var $entry = $('<div class="flavor-re-log-entry flavor-re-log-entry--error"></div>');
            $entry.append('<span class="flavor-re-log-entry__icon">&#10007;</span>');
            $entry.append('<span class="flavor-re-log-entry__text">' + label + ': ' + message + '</span>');
            $log.append($entry);
            $log.scrollTop($log[0].scrollHeight);
        },

        complete: function () {
            var elapsed = Math.round((Date.now() - this.startTime) / 1000);
            var minutes = Math.floor(elapsed / 60);
            var seconds = elapsed % 60;
            var timeStr = minutes > 0
                ? minutes + ' min ' + seconds + ' s'
                : seconds + ' s';

            $('#flavor-re-progress-bar-fill').css('width', '100%');
            $('#flavor-re-progress-percent').text('100%');
            $('#flavor-re-progress-status').text('Completado en ' + timeStr);
            this.updateStepList();

            $('#flavor-re-seed-complete').show()
                .find('.flavor-re-seed-complete__text')
                .text('Se han generado 8 agentes y 50 propiedades de prueba en ' + timeStr + '.');

            $('#flavor-re-seed-complete .button').on('click', function () {
                location.reload();
            });
        },

        fail: function () {
            $('#flavor-re-progress-status')
                .text('Error en el paso ' + (this.currentStep + 1) + '. Proceso detenido.')
                .addClass('flavor-re-progress-status--error');

            $('#flavor-re-seed-retry').show();
        }
    };

    // Inicializar
    SeedRunner.init();

    $(document).on('click', '#flavor-re-run-seed', function () {
        if (!confirm('¿Generar datos de prueba? Se crearán 8 agentes y 50 propiedades con imágenes. Este proceso puede tardar varios minutos.')) {
            return;
        }
        SeedRunner.start();
    });

    // Reintentar desde el paso donde falló
    $(document).on('click', '#flavor-re-seed-retry .button', function () {
        $('#flavor-re-seed-retry').hide();
        $('#flavor-re-progress-status').removeClass('flavor-re-progress-status--error');
        SeedRunner.runStep();
    });

    /**
     * Seeder - Eliminar datos de prueba
     */
    $(document).on('click', '#flavor-re-clean-seed', function () {
        var $btn = $(this);

        if (!confirm('¿Eliminar todos los datos de prueba? Esta acción no se puede deshacer.')) {
            return;
        }

        $btn.prop('disabled', true);
        $('#flavor-re-seed-actions').hide();
        $('#flavor-re-seed-panel').show();
        $('#flavor-re-seed-log').empty();
        $('#flavor-re-step-list').empty();
        $('#flavor-re-progress-bar-fill').css('width', '0%');
        $('#flavor-re-progress-percent').text('');
        $('#flavor-re-progress-status').text('Eliminando datos de prueba...');
        $('#flavor-re-seed-complete').hide();

        $.ajax({
            url: flavorRE.ajaxUrl,
            type: 'POST',
            data: {
                action: 'flavor_re_clean',
                nonce: flavorRE.nonce
            },
            success: function (response) {
                if (response.success) {
                    $('#flavor-re-progress-bar-fill').css('width', '100%');
                    $('#flavor-re-progress-status').text(response.data.message);
                    setTimeout(function () {
                        location.reload();
                    }, 2000);
                } else {
                    $('#flavor-re-progress-status').text('Error: ' + response.data.message);
                    $btn.prop('disabled', false);
                }
            },
            error: function () {
                $('#flavor-re-progress-status').text('Error de conexión.');
                $btn.prop('disabled', false);
            }
        });
    });

})(jQuery);
