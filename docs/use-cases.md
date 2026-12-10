# Use cases

Each use case lists who does it, the main flow, the rules that must hold, and the tests that prove it. Run all tests with `php vendor/bin/phpunit`.

| # | Use case | Actor | Rules that must hold | Tests |
|---|---|---|---|---|
| UC1 | Search hotels | Visitor | City, island (Bali, Lombok) or nickname (Jogja) works. Dates are validated before any provider call. Price shown is never below the provider's minimum selling price. Results page through one provider call. | `HotelSearchTest`: `test_search_lists_hotels_with_the_cheapest_allowed_price`, `test_islands_and_nicknames_are_understood`, `test_invalid_dates_never_reach_the_provider`, `test_long_results_are_paged_from_one_provider_call`, `test_results_can_be_filtered_and_sorted` |
| UC2 | Compare a hotel | Visitor | Offers show extra fees paid at the hotel. Provider HTML is sanitised. Provider errors are shown politely. Hotel details are reused; prices are asked every time. | `HotelSearchTest`: `test_detail_shows_offers_and_extra_fees_without_provider_markup`, `test_provider_failure_is_reported_politely`, `test_hotel_details_are_reused_but_prices_are_asked_each_time` |
| UC3 | Book a room | Guest (logged in) | Only a sandbox key allows booking. The price comes from the server, never the browser. Checkout never goes below the price on the hotel page. A double submit books once. Invalid details book nothing. Failed and unknown outcomes are recorded. | `HotelBookingTest`: `test_visitors_must_log_in_and_a_live_key_disables_booking`, `test_guest_books_with_the_price_the_provider_locked_and_can_cancel`, `test_checkout_never_goes_below_the_price_shown_on_the_hotel_page`, `test_invalid_guest_details_book_nothing`, `test_rejected_booking_is_marked_failed`, `test_server_error_leaves_the_booking_unknown_until_checked` |
| UC4 | Cancel a booking | Guest | Only the owner can see or cancel a booking. | `HotelBookingTest`: `test_guest_books_with_the_price_the_provider_locked_and_can_cancel`, `test_only_the_owner_may_touch_a_booking` |
| UC5 | Browse the lodging directory | Visitor | Works without the hotel provider. Filter by place, kind and name. The map gets only the lodgings on the page. The home page groups lodgings by island and kind. OpenStreetMap attribution is visible. Invalid rows in the snapshot are skipped. | `LodgingDirectoryTest` |
| UC6 | Manage an account | Guest | Password at least 8 characters. Login and registration are rate limited. A guest changes only their own account. | `AccountSafetyTest` |
| UC7 | Administer | Admin | Only admins reach the dashboard. Admins cannot delete another admin. | `AccessControlTest` |
| UC8 | Run behind a proxy | Operator | Links stay HTTPS behind a trusted proxy and ignore forwarded headers otherwise. | `DeploymentTest` |
| UC9 | Save and come back to hotels | Visitor | Every hotel card and hotel page has a save button. Saved and recently viewed hotels stay in the browser, are shown as plain text, and accept only same-site links and `https` photos. | `HotelSearchTest`: `test_hotels_can_be_saved_shared_and_remembered` |

## What is simulated

- Payment: never collects card or bank numbers. Checkout and voucher always say so.
- Booking: sent to the provider's sandbox; no room is really reserved.
- The lodging directory has no prices and cannot be booked.
