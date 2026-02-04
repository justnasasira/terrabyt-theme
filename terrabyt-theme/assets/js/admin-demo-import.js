/**
 * Admin Demo Import JavaScript
 */

(function($) {
    'use strict';

    var DemoImport = {
        steps: {},
        currentStep: 0,
        totalSteps: 0,
        stepKeys: [],

        init: function() {
            this.bindEvents();
        },

        bindEvents: function() {
            $('#terrabyt-import-demo').on('click', this.startImport.bind(this));
        },

        startImport: function(e) {
            e.preventDefault();

            if (!confirm(terrabytDemoImport.strings.confirm)) {
                return;
            }

            var $button = $(e.currentTarget);
            $button.addClass('loading');
            $button.find('.dashicons').removeClass('dashicons-download').addClass('dashicons-update');

            // Get import steps
            $.ajax({
                url: terrabytDemoImport.ajax_url,
                type: 'POST',
                data: {
                    action: 'terrabyt_import_demo',
                    nonce: terrabytDemoImport.nonce
                },
                success: function(response) {
                    if (response.success) {
                        DemoImport.steps = response.data.steps;
                        DemoImport.stepKeys = Object.keys(DemoImport.steps);
                        DemoImport.totalSteps = DemoImport.stepKeys.length;
                        DemoImport.currentStep = 0;

                        // Show progress
                        $('.terrabyt-demo-import-progress').show();
                        $('.terrabyt-demo-import-actions').hide();

                        // Start first step
                        DemoImport.runStep();
                    } else {
                        DemoImport.showError(response.data.message);
                        $button.removeClass('loading');
                    }
                },
                error: function() {
                    DemoImport.showError('Connection error. Please try again.');
                    $button.removeClass('loading');
                }
            });
        },

        runStep: function() {
            if (this.currentStep >= this.totalSteps) {
                this.completeImport();
                return;
            }

            var stepKey = this.stepKeys[this.currentStep];
            var stepName = this.steps[stepKey];

            // Update status
            this.updateStatus(stepName);

            // Run the step
            $.ajax({
                url: terrabytDemoImport.ajax_url,
                type: 'POST',
                data: {
                    action: 'terrabyt_import_step',
                    nonce: terrabytDemoImport.nonce,
                    step: stepKey
                },
                success: function(response) {
                    if (response.success) {
                        DemoImport.logMessage(response.data.message, 'success');
                        DemoImport.currentStep++;
                        DemoImport.updateProgress();
                        DemoImport.runStep();
                    } else {
                        DemoImport.logMessage(response.data.message, 'error');
                        DemoImport.showError(response.data.message);
                    }
                },
                error: function() {
                    DemoImport.logMessage('Step failed: ' + stepKey, 'error');
                    DemoImport.showError('Import step failed. Please try again.');
                }
            });
        },

        updateProgress: function() {
            var percentage = Math.round((this.currentStep / this.totalSteps) * 100);
            $('.progress-bar-fill').css('width', percentage + '%');
            $('.progress-percentage').text(percentage + '%');
        },

        updateStatus: function(message) {
            $('.progress-status').text(message);
            this.logMessage(message, 'info');
        },

        logMessage: function(message, type) {
            var $log = $('.progress-log');
            var $item = $('<div class="log-item ' + type + '"></div>');
            var time = new Date().toLocaleTimeString();
            $item.text('[' + time + '] ' + message);
            $log.append($item);
            $log.scrollTop($log[0].scrollHeight);
        },

        completeImport: function() {
            this.updateProgress();
            $('.progress-status').text(terrabytDemoImport.strings.complete);
            $('.terrabyt-demo-import-progress').addClass('complete');
            this.logMessage('Import completed successfully!', 'success');

            // Show success message
            var $notice = $('<div class="notice notice-success"><p><strong>' + terrabytDemoImport.strings.complete + '</strong> You can now customize your site.</p></div>');
            $('.terrabyt-demo-import-wrap h1').after($notice);
        },

        showError: function(message) {
            $('.terrabyt-demo-import-progress').addClass('error');
            $('.progress-status').text(terrabytDemoImport.strings.error + ': ' + message);

            // Show error notice
            var $notice = $('<div class="notice notice-error"><p><strong>' + terrabytDemoImport.strings.error + ':</strong> ' + message + '</p></div>');
            $('.terrabyt-demo-import-wrap h1').after($notice);
        }
    };

    $(function() {
        DemoImport.init();
    });

})(jQuery);
