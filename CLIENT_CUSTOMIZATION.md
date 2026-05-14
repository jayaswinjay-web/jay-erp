# JAY ERP White-Label Customization Guide

Steps to customize JAY ERP for your brand.

## Company Branding
1. **Company Name**: Update via Admin Panel > Settings > General
2. **Logo**: Upload logo (SVG/PNG, 200x50px recommended) via Admin Panel > Settings > Branding
3. **Favicon**: Upload favicon (ICO/PNG, 32x32px) via Admin Panel > Settings > Branding
4. **Accent Color**: Set hex value (e.g., `#0F4C81`) in `config/nexus.php`:
   ```php
   'accent_color' => '#0F4C81',
   ```
   Recompile CSS: `npm run build` to apply color to all views

## Module Management
- Toggle modules on/off via Admin Panel > Settings > Modules
- Disabled modules are hidden from all users except super admins

## Landing Page Content
- Update hero text, feature descriptions, pricing via Admin Panel > Settings > Landing Page
- Customize from the WYSIWYG editor (supports HTML)

## Email Templates
- Customize email templates in `resources/views/mail/`:
  - `invoice.blade.php`
  - `payment-receipt.blade.php`
  - `payslip.blade.php`
  - `welcome.blade.php`
  - `password-reset.blade.php`
- Use inline CSS for compatibility, JAY ERP accent color `#0F4C81`, Inter font

## Invoice/Document PDF Templates
- Customize PDF header logo, colors, footer text via Admin Panel > Settings > PDF Templates
- Upload custom header logo, set footer text (e.g., "© 2026 Your Company. All rights reserved.")
- Colors are inherited from the accent color set in `config/nexus.php`

## Custom Fields
- Add custom fields to major entities (Invoices, Clients, Employees) via Admin Panel > Settings > Custom Fields
- Fields are stored in JSON columns, no database migrations required
- Supported field types: Text, Number, Date, Dropdown, Checkbox

## Multi-Company Setup
1. Enable Multi-Company module via Admin Panel > Settings > Modules
2. Create new company via Admin Panel > Companies > Add Company
3. Assign users to companies, set company-specific branding
4. Users see data only for their assigned companies

## Brand Color Workflow
1. Set accent color hex in `config/nexus.php`
2. Run `npm install` (if not done)
3. Compile assets: `npm run build`
4. Verify color is applied to all buttons, headers, and branded elements
