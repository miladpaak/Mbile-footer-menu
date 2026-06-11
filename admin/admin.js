/* global mfmAdmin */
(function ($) {
  'use strict';

  const settings = $.extend(true, {}, mfmAdmin.settings || {});
  const icons = mfmAdmin.icons || [];

  function iconOptions(selected) {
    return icons.map(icon => `<option value="${escapeHtml(icon)}" ${icon === selected ? 'selected' : ''}>${escapeHtml(icon)}</option>`).join('');
  }

  function escapeHtml(value) {
    return String(value == null ? '' : value).replace(/[&<>'"]/g, char => ({
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      "'": '&#039;',
      '"': '&quot;'
    }[char]));
  }

  function itemTemplate(item, index) {
    const badge = item.badge || 0;
    return `
      <div class="mfm-item-editor" data-index="${index}">
        <div class="mfm-item-header">
          <strong>${escapeHtml(item.label || mfmAdmin.strings.addItem)}</strong>
          <button type="button" class="button-link-delete mfm-remove-item">Remove</button>
        </div>
        <div class="mfm-item-fields">
          <label>Label<input type="text" data-field="label" value="${escapeHtml(item.label || '')}"></label>
          <label>URL<input type="text" data-field="url" value="${escapeHtml(item.url || '/')}"></label>
          <label>Icon<select data-field="icon">${iconOptions(item.icon || 'home')}</select></label>
          <label>Badge<input type="number" min="0" data-field="badge" value="${escapeHtml(badge)}"></label>
          <label class="mfm-switch-row"><input type="checkbox" data-field="active" ${item.active ? 'checked' : ''}><span>Active</span></label>
        </div>
      </div>`;
  }

  function renderItems() {
    const items = settings.items || [];
    $('#mfm-items').html(items.map(itemTemplate).join(''));
  }

  function refreshIconSelects(selectedFabIcon) {
    $('.mfm-icon-select').html(iconOptions(selectedFabIcon || settings.fab_icon || 'payment'));
    $('#mfm-items select[data-field="icon"]').each(function () {
      const selected = $(this).val();
      $(this).html(iconOptions(selected));
    });
  }

  function showNotice(type, message) {
    $('#mfm-save-notice')
      .removeClass('notice-success notice-error notice-warning')
      .addClass(type)
      .find('p')
      .text(message)
      .end()
      .show();
  }

  function syncItemsFromDom() {
    settings.items = [];
    $('#mfm-items .mfm-item-editor').each(function () {
      const item = {};
      $(this).find('[data-field]').each(function () {
        const field = $(this).data('field');
        if (field === 'active') {
          item[field] = $(this).is(':checked');
        } else if (field === 'badge') {
          item[field] = parseInt($(this).val(), 10) || 0;
        } else {
          item[field] = $(this).val();
        }
      });
      item.id = (item.label || 'item').toLowerCase().replace(/[^a-z0-9_-]+/g, '-').replace(/^-+|-+$/g, '') || `item-${Date.now()}`;
      settings.items.push(item);
    });
  }

  function collectSettings() {
    syncItemsFromDom();
    const form = $('#mfm-settings-form');
    ['enabled', 'hide_desktop', 'smart_scroll', 'analytics', 'fab_enabled'].forEach(name => {
      settings[name] = form.find(`[name="${name}"]`).is(':checked');
    });
    ['template', 'bg_color', 'border_color', 'active_color', 'text_color', 'fab_color', 'fab_url', 'fab_icon'].forEach(name => {
      settings[name] = form.find(`[name="${name}"]`).val();
    });
    ['menu_height', 'breakpoint', 'blur'].forEach(name => {
      settings[name] = parseInt(form.find(`[name="${name}"]`).val(), 10) || settings[name];
    });
    return settings;
  }

  function applyTemplate(templateKey) {
    const template = (mfmAdmin.templates || {})[templateKey];
    if (!template) return;
    Object.keys(template).forEach(key => {
      if (key === 'name') return;
      $(`[name="${key}"]`).val(template[key]);
    });
  }

  $(function () {
    refreshIconSelects(settings.fab_icon || 'payment');
    renderItems();

    $('#mfm-template').on('change', function () {
      applyTemplate($(this).val());
    });

    $('#mfm-add-item').on('click', function () {
      syncItemsFromDom();
      settings.items.push({ label: mfmAdmin.strings.addItem, url: '/', icon: 'home', active: true, badge: 0 });
      renderItems();
    });

    $('#mfm-items').on('click', '.mfm-remove-item', function () {
      syncItemsFromDom();
      const index = $(this).closest('.mfm-item-editor').data('index');
      settings.items.splice(index, 1);
      renderItems();
    });

    $('#mfm-items').on('input change', '[data-field]', function () {
      const editor = $(this).closest('.mfm-item-editor');
      const label = editor.find('[data-field="label"]').val() || mfmAdmin.strings.addItem;
      editor.find('.mfm-item-header strong').text(label);
    });

    $('#mfm-upload-icon').on('click', function () {
      const input = document.getElementById('mfm-svg-file');
      if (!input || !input.files || !input.files[0]) {
        showNotice('notice-warning', 'Please choose an SVG file first.');
        return;
      }

      const fd = new FormData();
      fd.append('action', 'mfm_upload_icon');
      fd.append('nonce', mfmAdmin.nonce);
      fd.append('svg_file', input.files[0]);

      $.ajax({
        url: mfmAdmin.ajaxUrl,
        method: 'POST',
        data: fd,
        processData: false,
        contentType: false
      }).done(function (response) {
        if (response && response.success && response.data && response.data.icon_name) {
          const iconName = response.data.icon_name;
          if (!icons.includes(iconName)) icons.push(iconName);
          settings.fab_icon = iconName;
          refreshIconSelects(iconName);
          showNotice('notice-success', 'Icon uploaded. Save settings to use it in the menu.');
        } else {
          showNotice('notice-error', response && response.data ? response.data : 'Upload failed.');
        }
      }).fail(function () {
        showNotice('notice-error', 'Upload failed.');
      });
    });

    $('#mfm-settings-form').on('submit', function (event) {
      event.preventDefault();
      const button = $('#mfm-save-settings');
      button.prop('disabled', true).text(mfmAdmin.strings.saving);

      $.post(mfmAdmin.ajaxUrl, {
        action: 'mfm_save_settings',
        nonce: mfmAdmin.nonce,
        settings: JSON.stringify(collectSettings())
      }).done(function (response) {
        if (response && response.success) {
          showNotice('notice-success', mfmAdmin.strings.saved);
        } else {
          showNotice('notice-error', response && response.data ? response.data : mfmAdmin.strings.error);
        }
      }).fail(function () {
        showNotice('notice-error', mfmAdmin.strings.error);
      }).always(function () {
        button.prop('disabled', false).text('Save Settings');
      });
    });
  });
})(jQuery);
