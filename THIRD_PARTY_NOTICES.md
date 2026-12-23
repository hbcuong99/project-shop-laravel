# Third-party notices

The [MIT license](LICENSE) covers the application code of this repository. The
bundled templates and libraries below keep their own licenses.

| Component | Location | License |
| --- | --- | --- |
| Coza Store template by [Colorlib](https://colorlib.com) | `public/template` (except `admin`), `khkzuztggmlehaea` | CC BY 3.0. **The link back to Colorlib in the shop footer must stay.** |
| [AdminLTE 3.2.0](https://adminlte.io) and its plugins | `public/template/admin`, `AdminLTE-3.2.0` | MIT ([text](public/template/admin/LICENSE)); each plugin has its own license |
| [Isotope](https://isotope.metafizzy.co) | `public/template/vendor/isotope` | **GPLv3 for open source use**, or a paid commercial license |
| Other storefront libraries (jQuery, Bootstrap, Slick, Select2 and others) | `public/template/vendor` | See the header of each file |
| Font Awesome 4.7 | `public/template/fonts/font-awesome-4.7.0` | Font: SIL OFL 1.1, CSS: MIT |
| Other fonts and icon sets | `public/template/fonts` | See the upstream projects |

Before using this project commercially:

- Buy an Isotope license or replace the library. It only arranges the product
  grid.
- Replace the photos in `public/template/images` with your own. They are demo
  material that came with the template, and their origin has not been verified.

PHP packages are installed by Composer and are not part of this repository.
Run `composer licenses` to list their licenses.
