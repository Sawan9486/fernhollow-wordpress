=== Fernhollow Clinic ===
Requires at least: 7.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 0.1.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

An appointment request form for a small clinic. It sends no email and asks other websites for nothing.

== Description ==

* Add the block "Appointment request form" to any page. Its notes can be changed in the block's settings.
* Requests appear under "Requests" for administrators and editors. Each has a status: New, Contacted, Booked or Closed.
* A request is deleted 30 days after it was sent, also from the bin. This doesn't need WordPress's scheduler: the first visit to the site after that moment does it, at most once an hour. A site nobody visits at all runs no code, so point a server cron job at wp-cron.php if that matters.
* Deactivating the plugin stops the deleting. Uninstalling it deletes every request.
* A page's excerpt becomes its description for search engines, and its featured image the picture shown when someone shares it.

= Limits =
One visitor can send 5 requests in 10 minutes and 20 a day. Everyone together can send 200 a day. Visitors are counted by a code made from their address, and the address itself is not kept.

Behind a proxy or CDN all visitors can seem to share one address. Use the filter `fernhollow_clinic_visitor_address` to return the real one.

== Copyright ==

Fernhollow Clinic is distributed under the terms of the GNU GPL, version 2 or later.

Icons: Phosphor Icons, MIT licence, https://phosphoricons.com. The licence is in assets/icons/LICENSE.
