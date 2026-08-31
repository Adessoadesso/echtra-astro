<?php
// No direct access
defined('_JEXEC') or die('Restricted access');

return array(
    array(
        'email_key' => 'booking_reminder',
        'email_subject' => 'Booking Reminder',
        'email_content' => '<div style="font-family: Arial, sans-serif; line-height: 1.5; background-color: #f4f4f4; padding: 20px;">
<div style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
<h2 style="color: #333;">Reminder: Upcoming Booking Details</h2>
<p style="color: #555;">This is a reminder for your upcoming booking.</p>
<h3 style="color: #333;">Personal Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Name:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Name}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>E-Mail:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Email}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Phone:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Phone}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Country:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Country}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>City:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{City}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>State:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{State}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Zip:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Zip}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Address:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Address}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Notes:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Notes}</td>
</tr>
</tbody>
</table>
<h3 style="color: #333;">Booking Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Booking ID:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{BookingID}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Deposit:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Deposit}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Total:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Total}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Tax:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Tax}</td>
</tr>
</tbody>
</table>
<h3 style="color: #333;">Services:</h3>
<p style="margin: 0;">{Services}</p>
<p style="color: #555;">If you want to cancel your booking, follow the next link: <a style="color: #007bff;" href="{CancelURL}">{CancelURL}</a></p>
<p style="color: #555;">Thank you, we will contact you ASAP.</p>
</div>
</div>'
    ),
    array(
        'email_key' => 'confirmation_email',
        'email_subject' => 'Booking Confirmation',
        'email_content' => '<div style="font-family: Arial, sans-serif; line-height: 1.5; background-color: #f4f4f4; padding: 20px;">
		<div style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
			<h2 style="color: #333;">Booking Confirmation</h2>
			<p style="color: #555;">You\'ve just made a booking.</p>

			<h3 style="color: #333;">Personal Details:</h3>
			<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
				<tbody>
					<tr>
						<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Name:</strong></td>
						<td style="border: 1px solid #ddd; padding: 10px;">{Name}</td>
					</tr>
					<tr>
						<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>E-Mail:</strong></td>
						<td style="border: 1px solid #ddd; padding: 10px;">{Email}</td>
					</tr>
					<tr>
						<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Phone:</strong></td>
						<td style="border: 1px solid #ddd; padding: 10px;">{Phone}</td>
					</tr>
					<tr>
						<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Country:</strong></td>
						<td style="border: 1px solid #ddd; padding: 10px;">{Country}</td>
					</tr>
					<tr>
						<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>City:</strong></td>
						<td style="border: 1px solid #ddd; padding: 10px;">{City}</td>
					</tr>
					<tr>
						<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>State:</strong></td>
						<td style="border: 1px solid #ddd; padding: 10px;">{State}</td>
					</tr>
					<tr>
						<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Zip:</strong></td>
						<td style="border: 1px solid #ddd; padding: 10px;">{Zip}</td>
					</tr>
					<tr>
						<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Address:</strong></td>
						<td style="border: 1px solid #ddd; padding: 10px;">{Address}</td>
					</tr>
					<tr>
						<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Notes:</strong></td>
						<td style="border: 1px solid #ddd; padding: 10px;">{Notes}</td>
					</tr>
				</tbody>
			</table>

			<h3 style="color: #333;">Booking Details:</h3>
			<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
				<tbody>
					<tr>
						<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Booking ID:</strong></td>
						<td style="border: 1px solid #ddd; padding: 10px;">{BookingID}</td>
					</tr>
					<tr>
						<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Deposit:</strong></td>
						<td style="border: 1px solid #ddd; padding: 10px;">{Deposit}</td>
					</tr>
					<tr>
						<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Total:</strong></td>
						<td style="border: 1px solid #ddd; padding: 10px;">{Total}</td>
					</tr>
					<tr>
						<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Tax:</strong></td>
						<td style="border: 1px solid #ddd; padding: 10px;">{Tax}</td>
					</tr>
				</tbody>
			</table>

			<h3 style="color: #333;">Services:</h3>
			<div style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9; margin-bottom: 20px;">
				{Services}
			</div>

			<h3 style="color: #333;">Your QR Code:</h3>
			<div style="text-align: center; margin-bottom: 20px;">
				<img src="{QRCodeURL}" alt="QR Code" style="max-width: 100%; height: auto; border: 1px solid #ddd; border-radius: 4px;">
			</div>

			<p style="color: #555;">If you want to cancel your booking, follow the next link: <a href="{CancelURL}" style="color: #007bff;">{CancelURL}</a></p>
			<p style="color: #555;">Thank you, we will contact you ASAP.</p>
		</div>
	</div>'
    ),
    array(
        'email_key' => 'payment_message',
        'email_subject' => 'Payment message',
        'email_content' => '<div style="font-family: Arial, sans-serif; line-height: 1.5; background-color: #f4f4f4; padding: 20px;">
<div style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
<h2 style="color: #333;">Payment Successful: Booking Confirmation</h2>
<p style="color: #555;">Thank you! Your payment has been successfully processed, and your booking is now confirmed.</p>
<h3 style="color: #333;">Personal Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Name:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Name}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>E-Mail:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Email}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Phone:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Phone}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Country:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Country}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>State:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{State}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Zip:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Zip}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Address:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Address}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Notes:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Notes}</td>
</tr>
</tbody>
</table>
<h3 style="color: #333;">Booking Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Booking ID:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{BookingID}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Deposit:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Deposit}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Total:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Total}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Tax:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Tax}</td>
</tr>
</tbody>
</table>
<h3 style="color: #333;">Services:</h3>
{Services}
<p style="color: #555;">If you want to cancel your booking, follow the next link: <a style="color: #007bff;" href="{CancelURL}">{CancelURL}</a></p>
<p style="color: #555;">Thank you, we will contact you ASAP.</p>
</div>
</div>'
    ),
    array(
        'email_key' => 'employee_notification',
        'email_subject' => 'New booking',
        'email_content' => '<div style="font-family: Arial, sans-serif; line-height: 1.5; background-color: #f4f4f4; padding: 20px;">
<div style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
<h2 style="color: #333;">New Booking Notification</h2>
<p style="color: #555;">You have received a new booking from a customer for one of your services.</p>
<h3 style="color: #333;">Personal Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Name:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Name}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>E-Mail:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Email}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Phone:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Phone}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Country:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Country}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>State:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{State}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Zip:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Zip}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Address:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Address}</td>
</tr>
</tbody>
</table>
<h3 style="color: #333;">Booking Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Services:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Services}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Start Time:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Starttime}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>End Time:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Endtime}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Booking Date:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Bookingdate}</td>
</tr>
</tbody>
</table>
<p style="color: #555;">Please prepare for the upcoming appointment. Thank you!</p>
</div>
</div>'
    ),
    array(
        'email_key' => 'admin_notification',
        'email_subject' => 'New booking from your site',
        'email_content' => '<div style="font-family: Arial, sans-serif; line-height: 1.5; background-color: #f4f4f4; padding: 20px;">
<div style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
<h2 style="color: #333;">New Service Booking Notification</h2>
<p style="color: #555;">A customer has booked a service through your site. Please review the details below.</p>
<h3 style="color: #333;">Personal Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Name:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Name}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>E-Mail:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Email}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Phone:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Phone}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Country:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Country}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>City:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{City}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>State:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{State}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Zip:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Zip}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Address:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Address}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Notes:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Notes}</td>
</tr>
</tbody>
</table>
<h3 style="color: #333;">Booking Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Booking ID:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{BookingID}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Deposit:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Deposit}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Total:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Total}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Tax:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Tax}</td>
</tr>
</tbody>
</table>
<h3 style="color: #333;">Services:</h3>
{Services}
<p style="color: #555;">Please take note of this new booking and ensure all preparations are in place. Thank you!</p>
</div>
</div>'
    ),
    array(
        'email_key' => 'admin_order_cancelled',
        'email_subject' => 'Order has been removed',
        'email_content' => '<div style="font-family: Arial, sans-serif; line-height: 1.5; background-color: #f4f4f4; padding: 20px;">
<div style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
<h2 style="color: #333;">Booking cancellation Notification</h2>
<p style="color: #555;">A customer has cancelled a booking through your site. Please review the details below.</p>
<h3 style="color: #333;">Personal Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Name:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Name}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>E-Mail:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Email}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Phone:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Phone}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Country:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Country}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>City:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{City}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>State:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{State}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Zip:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Zip}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Address:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Address}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Notes:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Notes}</td>
</tr>
</tbody>
</table>
<h3 style="color: #333;">Booking Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Booking ID:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{BookingID}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Deposit:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Deposit}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Total:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Total}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Tax:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Tax}</td>
</tr>
</tbody>
</table>
<h3 style="color: #333;">Services:</h3>
{Services}
<p style="color: #555;">Please take note of this new booking and ensure all preparations are in place. Thank you!</p>
</div>
</div>'
    ),
    array(
        'email_key' => 'employee_order_cancelled',
        'email_subject' => 'Order has been removed',
        'email_content' => '<div style="font-family: Arial, sans-serif; line-height: 1.5; background-color: #f4f4f4; padding: 20px;">
<div style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
<h2 style="color: #333;">Booking cancellation Notification</h2>
<p style="color: #555;">One customer has cancelled his(her) booking for one service.</p>
<h3 style="color: #333;">Personal Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Name:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Name}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>E-Mail:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Email}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Phone:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Phone}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Country:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Country}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>State:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{State}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Zip:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Zip}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Address:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Address}</td>
</tr>
</tbody>
</table>
<h3 style="color: #333;">Booking Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Services:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Services}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Start Time:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Starttime}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>End Time:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Endtime}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Booking Date:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Bookingdate}</td>
</tr>
</tbody>
</table>
<p style="color: #555;">Please prepare for the upcoming appointment. Thank you!</p>
</div>
</div>'
    ),
    array(
        'email_key' => 'order_status_changed_to_customer',
        'email_subject' => 'Your Order status has been changed',
        'email_content' => '<div style="font-family: Arial, sans-serif; line-height: 1.5; background-color: #f4f4f4; padding: 20px;">
<div style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
<h2 style="color: #333;">Booking update</h2>
<p style="color: #555;">Your Order status has been changed to {new_status}</p>
<h3 style="color: #333;">Personal Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Name:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Name}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>E-Mail:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Email}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Phone:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Phone}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Country:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Country}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>City:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{City}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>State:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{State}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Zip:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Zip}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Address:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Address}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Notes:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Notes}</td>
</tr>
</tbody>
</table>
<h3 style="color: #333;">Booking Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Booking ID:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{BookingID}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Deposit:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Deposit}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Total:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Total}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Tax:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Tax}</td>
</tr>
</tbody>
</table>
<h3 style="color: #333;">Services:</h3>
<div style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9; margin-bottom: 20px;">{Services}</div>
<h3 style="color: #333;">Your QR Code:</h3>
<div style="text-align: center; margin-bottom: 20px;"><img style="max-width: 100%; height: auto; border: 1px solid #ddd; border-radius: 4px;" src="{QRCodeURL}" alt="QR Code"></div>
<p style="color: #555;">If you want to cancel your booking, follow the next link: <a style="color: #007bff;" href="{CancelURL}">{CancelURL}</a></p>
<p style="color: #555;">Thank you, we will contact you ASAP.</p>
</div>
</div>'
    ),
    array(
        'email_key' => 'order_status_changed_to_employee',
        'email_subject' => 'Order status has been changed',
        'email_content' => '<div style="font-family: Arial, sans-serif; line-height: 1.5; background-color: #f4f4f4; padding: 20px;">
<div style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
<h2 style="color: #333;">Booking Update</h2>
<p style="color: #555;">A customer\'s service appointment has been successfully changed to {new_status}. Check the details for your preparation.</p>
<h3 style="color: #333;">Personal Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Name:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Name}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>E-Mail:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Email}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Phone:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Phone}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Country:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Country}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>State:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{State}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Zip:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Zip}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Address:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Address}</td>
</tr>
</tbody>
</table>
<h3 style="color: #333;">Booking Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Services:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Services}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Start Time:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Starttime}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>End Time:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Endtime}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Booking Date:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Bookingdate}</td>
</tr>
</tbody>
</table>
<p style="color: #555;">Please prepare for the upcoming appointment. Thank you!</p>
</div>
</div>'
    ),
    array(
        'email_key' => 'new_comment_added',
        'email_subject' => 'New Comment added',
        'email_content' => '<p>Dear administrator,</p>
<p>New comment on {service}/ {employee} has been added by {username}</p>
<p><b>Author:</b> {author}</p>
<p><b>Title:</b> {title}</p>
<p><b>Message:</b> {message}</p>
<p><b>Rate:</b> {rate}</p>
<p>____________________________________________________________</p>
<p>Thank you,</p>
<p>Administration Team</p>'
    ),
    array(
        'email_key' => 'comment_approved',
        'email_subject' => 'Your comment has been approved',
        'email_content' => '<p>Dear {username},</p>
<p>Your comment on {service}/ {employee} on {created_date} has been approved.</p>'
    ),
    array(
        'email_key' => 'confirmation_email_offline',
        'email_subject' => 'Confirmation message',
        'email_content' => '<div style="font-family: Arial, sans-serif; line-height: 1.5; background-color: #f4f4f4; padding: 20px;">
<div style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
<h2 style="color: #333;">Booking Confirmation</h2>
<p style="color: #555;">Thank you for your booking! Here are the details of your appointment:</p>
<h3 style="color: #333;">Personal Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Name:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Name}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>E-Mail:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Email}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Phone:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Phone}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Country:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Country}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>City:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{City}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>State:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{State}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Zip:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Zip}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Address:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Address}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Notes:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Notes}</td>
</tr>
</tbody>
</table>
<h3 style="color: #333;">Booking Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Booking ID:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{BookingID}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Deposit:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Deposit}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Total:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Total}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Tax:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Tax}</td>
</tr>
</tbody>
</table>
<h3 style="color: #333;">Services:</h3>
{Services}
<p style="color: #555;">If you want to cancel your booking, please follow this link: <a style="color: #007bff;" href="{CancelURL}">Cancel Booking</a></p>
<h3 style="color: #333;">Payment Information:</h3>
<p style="color: #555;">Your subscription is now pending. Please send payment to our bank account. Our bank information is as follows:</p>
<p style="font-weight: bold;">Account Holder Name, Bank Name, Account Number: XXXYYYZZZZ</p>
<p style="color: #555;">After receiving your payment, we will activate your membership, and you can start accessing resources on our website.</p>
<p style="color: #555;">Regards,</p>
<p style="color: #555;"><strong>Company Name</strong></p>
</div>
</div>'
    ),
    array(
        'email_key' => 'employee_notification_new',
        'email_subject' => 'New Booking',
        'email_content' => '<div style="font-family: Arial, sans-serif; line-height: 1.5; background-color: #f4f4f4; padding: 20px;">
<div style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
<h2 style="color: #333;">New Booking Notification</h2>
<p style="color: #555;">You have received a new booking from a customer for one of your services.</p>
<h3 style="color: #333;">Personal Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Name:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Name}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>E-Mail:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Email}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Phone:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Phone}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Country:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Country}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>State:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{State}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Zip:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Zip}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Address:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Address}</td>
</tr>
</tbody>
</table>
<h3 style="color: #333;">Booking Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Booked Services:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Timeslots}</td>
</tr>
</tbody>
</table>
<p style="color: #555;">Please prepare for the upcoming appointment. Thank you!</p>
</div>
</div>'
    ),
    array(
        'email_key' => 'employee_order_cancelled_new',
        'email_subject' => 'Order has been removed',
        'email_content' => '<div style="font-family: Arial, sans-serif; line-height: 1.5; background-color: #f4f4f4; padding: 20px;">
<div style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
<h2 style="color: #333;">Booking cancellation Notification</h2>
<p style="color: #555;">One customer has cancelled his(her) booking for one service.</p>
<h3 style="color: #333;">Personal Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Name:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Name}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>E-Mail:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Email}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Phone:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Phone}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Country:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Country}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>State:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{State}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Zip:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Zip}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Address:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Address}</td>
</tr>
</tbody>
</table>
<h3 style="color: #333;">Booking Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Services:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Timeslots}</td>
</tr>
</tbody>
</table>
<p style="color: #555;">Please prepare for the upcoming appointment. Thank you!</p>
</div>
</div>'
    ),
    array(
        'email_key' => 'customer_cancel_order',
        'email_subject' => 'Your order has been removed',
        'email_content' => '<p>Your order {BookingID} has been cancelled</p><p>Regards</p>'
    ),
    array(
        'email_key' => 'confirmation_email_offline_received',
        'email_subject' => 'Order confirmation',
        'email_content' => '<p>You have just made a booking, money has been transferred <br /><br />Personal details:<br />Name: {Name}<br />E-Mail: {Email}<br />Phone: {Phone}<br />Country: {Country}<br />City: {City}<br />State: {State}<br />Zip: {Zip}<br />Address: {Address}<br />Notes: {Notes}<br /><br />Booking details:<br />Booking ID: {BookingID}<br />Services: {Services}<br />Deposit: {Deposit}<br />Total: {Total}<br />Tax: {Tax}<br /><br />If you want to cancel your booking follow next link: {CancelURL}</p><p>Regards,</p><p>Company Name</p>'
    ),
    array(
        'email_key' => 'admin_notification_offline_credit',
        'email_subject' => 'New Offline Credit Booking made',
        'email_content' => '<div style="font-family: Arial, sans-serif; line-height: 1.5; background-color: #f4f4f4; padding: 20px;">
<div style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
<h2 style="color: #333;">New Service Booking Notification</h2>
<p style="color: #555;">You have received a new service booking from your site. Here are the details:</p>
<h3 style="color: #333;">Personal Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Name:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Name}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>E-Mail:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Email}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Phone:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Phone}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Country:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Country}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>City:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{City}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>State:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{State}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Zip:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Zip}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Address:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Address}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Notes:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Notes}</td>
</tr>
</tbody>
</table>
<h3 style="color: #333;">Booking Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Booking ID:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{BookingID}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Deposit:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Deposit}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Total:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Total}</td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;"><strong>Tax:</strong></td>
<td style="border: 1px solid #ddd; padding: 10px;">{Tax}</td>
</tr>
</tbody>
</table>
<h3 style="color: #333;">Services:</h3>
{Services}
<h3 style="color: #333;">Payment Information:</h3>
<p style="color: #555;">The last four digits of the credit card used for this booking: <strong>{4lastdigits}</strong></p>
<p style="color: #555;">Regards,</p>
<p style="color: #555;"><strong>Company Name</strong></p>
</div>
</div>'
    ),
    array(
        'email_key' => 'attended_thankyou_email',
        'email_subject' => 'Thank you for using our service',
        'email_content' => ''
    ),
    array(
        'email_key' => 'payment_request',
        'email_subject' => 'Payment Request For Order {BookingID}',
        'email_content' => '<p>Dear {Name}</p><p>Thanks for booking for our service {BookingID}. You have not made payment for the subscription yet, so please click on this link {payment_link} to process payment for the order. The amount you have to pay is {Total}.</p><p>Once payment is processed, your order will become active and you can attend the events on time.</p><p>Regards,</p><p>Website Administrator Team</p>'
    ),
    array(
        'email_key' => 'payment_failure',
        'email_subject' => 'Payment failure',
        'email_content' => '<div style="font-family: Arial, sans-serif; line-height: 1.5; background-color: #f4f4f4; padding: 20px;">
<div style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
<h2 style="color: #333;">Payment Failure Notification</h2>
<p style="color: #555;">Dear <strong>{Name}</strong>,</p>
<p style="color: #555;">We regret to inform you that your payment for order <strong>#{BookingID}</strong> has failed. Please try to make your booking again.</p>
<p style="color: #555;">If you have any questions or need assistance, feel free to contact us.</p>
<p style="color: #555;">Regards,</p>
<p style="color: #555;"><strong>Website Administrator Team</strong></p>
</div>
</div>'
    ),
    array(
        'email_key' => 'order_item_cancelled_to_administrator',
        'email_subject' => 'Order Item has just been cancelled',
        'email_content' => '<div style="font-family: Arial, sans-serif; line-height: 1.5; background-color: #f4f4f4; padding: 20px;">
<div style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
<h2 style="color: #333;">Order Cancellation Notification</h2>
<p style="color: #555;">We would like to inform you that the order <strong>{orderitem}</strong> has just been cancelled.</p>
<p style="color: #555;">If you have any questions or need further assistance, please feel free to reach out.</p>
<p style="color: #555;">Thank you!</p>
<p style="color: #555;"><strong>Best Regards,</strong></p>
<p style="color: #555;"><strong>Your Company Name</strong></p>
</div>
</div>'
    ),
    array(
        'email_key' => 'order_item_cancelled_to_employee',
        'email_subject' => 'Order item has just been cancelled',
        'email_content' => '<div style="font-family: Arial, sans-serif; line-height: 1.5; background-color: #f4f4f4; padding: 20px;">
<div style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
<h2 style="color: #333;">Order Cancellation Notification</h2>
<p style="color: #555;">We would like to inform you that the order <strong>{orderitem}</strong> has just been cancelled.</p>
<p style="color: #555;">If you have any questions or need further assistance, please feel free to reach out.</p>
<p style="color: #555;">Thank you!</p>
<p style="color: #555;"><strong>Best Regards,</strong></p>
<p style="color: #555;"><strong>Your Company Name</strong></p>
</div>
</div>'
    ),
    array(
        'email_key' => 'order_item_cancelled_to_customer',
        'email_subject' => 'Your order item has just been cancelled',
        'email_content' => '<div style="font-family: Arial, sans-serif; line-height: 1.5; background-color: #f4f4f4; padding: 20px;">
<div style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
<h2 style="color: #333;">Order Cancellation Notification</h2>
<p style="color: #555;">Hi,</p>
<p style="color: #555;">We would like to inform you that the order <strong>{orderitem}</strong> has just been cancelled.</p>
<p style="color: #555;">If you have any questions or need further assistance, please feel free to reach out.</p>
<p style="color: #555;">Thank you!</p>
<p style="color: #555;"><strong>Best Regards,</strong></p>
<p style="color: #555;"><strong>Your Company Name</strong></p>
</div>
</div>'
    ),
    array(
        'email_key' => 'order_updated_notification',
        'email_subject' => 'Order {BookingID} has just been updated',
        'email_content' => '<div style="font-family: Arial, sans-serif; line-height: 1.5; background-color: #f4f4f4; padding: 20px;">
<div style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
<h2 style="color: #333;">Order Update Notification</h2>
<p style="color: #555;">Dear Administrator,</p>
<p style="color: #555;">We would like to inform you that order <strong>{BookingID}</strong> has just been updated by <strong>{user}</strong>. Here are the order details:</p>
<div style="border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9;">
<p style="color: #555;">{Services}</p>
</div>
<p style="color: #555;">If you have any questions or need further assistance, please feel free to reach out.</p>
<p style="color: #555;">Thank you!</p>
<p style="color: #555;"><strong>Best Regards,</strong></p>
<p style="color: #555;"><strong>Your Company Name</strong></p>
</div>
</div>'
    ),
    array(
        'email_key' => 'remain_payment_notify_administrator',
        'email_subject' => 'New received payment {BookingID}',
        'email_content' => '<div style="font-family: Arial, sans-serif; line-height: 1.5; background-color: #f4f4f4; padding: 20px;">
<div style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
<h2 style="color: #333;">Remaining Payment Notification</h2>
<p style="color: #555;">Customer <strong>{Name}</strong> has just made the remaining payment for booking <strong>{BookingID}</strong>.</p>
<h3 style="color: #333;">Personal Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<th style="border: 1px solid #ddd; padding: 8px; background-color: #f2f2f2;">Field</th>
<th style="border: 1px solid #ddd; padding: 8px; background-color: #f2f2f2;">Details</th>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 8px;">Name</td>
<td style="border: 1px solid #ddd; padding: 8px;"><strong>{Name}</strong></td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 8px;">E-Mail</td>
<td style="border: 1px solid #ddd; padding: 8px;"><strong>{Email}</strong></td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 8px;">Phone</td>
<td style="border: 1px solid #ddd; padding: 8px;"><strong>{Phone}</strong></td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 8px;">Country</td>
<td style="border: 1px solid #ddd; padding: 8px;"><strong>{Country}</strong></td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 8px;">State</td>
<td style="border: 1px solid #ddd; padding: 8px;"><strong>{State}</strong></td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 8px;">Zip</td>
<td style="border: 1px solid #ddd; padding: 8px;"><strong>{Zip}</strong></td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 8px;">Address</td>
<td style="border: 1px solid #ddd; padding: 8px;"><strong>{Address}</strong></td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 8px;">Notes</td>
<td style="border: 1px solid #ddd; padding: 8px;"><strong>{Notes}</strong></td>
</tr>
</tbody>
</table>
<h3 style="color: #333;">Booking Details:</h3>
<table style="width: 100%; border-collapse: collapse;">
<tbody>
<tr>
<th style="border: 1px solid #ddd; padding: 8px; background-color: #f2f2f2;">Field</th>
<th style="border: 1px solid #ddd; padding: 8px; background-color: #f2f2f2;">Details</th>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 8px;">Amount</td>
<td style="border: 1px solid #ddd; padding: 8px;"><strong>{Amount}</strong></td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 8px;">Transaction ID</td>
<td style="border: 1px solid #ddd; padding: 8px;"><strong>{remainpaymentTransactionID}</strong></td>
</tr>
</tbody>
</table>
<h3 style="color: #333;">Services:</h3>
{Services}
<p style="color: #555;">Thank you!</p>
<p style="color: #555;"><strong>Best Regards,</strong></p>
<p style="color: #555;"><strong>Your Company Name</strong></p>
</div>
</div>'
    ),
    array(
        'email_key' => 'remain_payment_notify_customer',
        'email_subject' => 'You have just made remain payment for order: #{BookingID}',
        'email_content' => '<div style="font-family: Arial, sans-serif; line-height: 1.5; background-color: #f4f4f4; padding: 20px;">
<div style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
<h2 style="color: #333;">Booking Details</h2>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<th style="border: 1px solid #ddd; padding: 8px; background-color: #f2f2f2;">Field</th>
<th style="border: 1px solid #ddd; padding: 8px; background-color: #f2f2f2;">Details</th>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 8px;">Booking ID</td>
<td style="border: 1px solid #ddd; padding: 8px;"><strong>{BookingID}</strong></td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 8px;">Services</td>
<td style="border: 1px solid #ddd; padding: 8px;"><strong>{Services}</strong></td>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 8px;">Amount</td>
<td style="border: 1px solid #ddd; padding: 8px;"><strong>{Amount}</strong></td>
</tr>
</tbody>
</table>
<p style="color: #555;">Thank you for your payment! Your booking is now fully paid.</p>
<p style="color: #555;"><strong>Best Regards,</strong></p>
<p style="color: #555;"><strong>Your Company Name</strong></p>
</div>
</div>'
    ),
    array(
        'email_key' => 'employee_unavailable',
        'email_subject' => 'Your booked employee is unavailable',
        'email_content' => 'Dear {name},
The employee: {employee_name} in your booking {serivce} is now unavailable. 
Thanks for your understanding.'
    ),
    array(
        'email_key' => 'order_item_created_to_customer',
        'email_subject' => 'New order item created',
        'email_content' => '<div style="font-family: Arial, sans-serif; line-height: 1.5; background-color: #f4f4f4; padding: 20px;">
<div style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
<h2 style="color: #333;">New Order Notification</h2>
<p style="color: #555;">Dear <strong>{name}</strong>,</p>
<p style="color: #555;">A new order item has just been created in booking <strong>{BookingId}</strong>. Here are the details:</p>
<h3 style="color: #333;">Order Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<th style="border: 1px solid #ddd; padding: 8px; background-color: #f2f2f2;">Field</th>
<th style="border: 1px solid #ddd; padding: 8px; background-color: #f2f2f2;">Details</th>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 8px;">Timeslot</td>
<td style="border: 1px solid #ddd; padding: 8px;"><strong>{timeslot}</strong></td>
</tr>
</tbody>
</table>
<p style="color: #555;">Thanks,</p>
</div>
</div>'
    ),
    array(
        'email_key' => 'order_item_created_to_admin',
        'email_subject' => 'New order item created',
        'email_content' => '<div style="font-family: Arial, sans-serif; line-height: 1.5; background-color: #f4f4f4; padding: 20px;">
<div style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
<h2 style="color: #333;">New Order Notification</h2>
<p style="color: #555;">Dear Administrator,</p>
<p style="color: #555;">A new order item has just been created in booking <strong>{BookingId}</strong>. Here are the details:</p>
<h3 style="color: #333;">Order Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<th style="border: 1px solid #ddd; padding: 8px; background-color: #f2f2f2;">Field</th>
<th style="border: 1px solid #ddd; padding: 8px; background-color: #f2f2f2;">Details</th>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 8px;">Timeslot</td>
<td style="border: 1px solid #ddd; padding: 8px;"><strong>{timeslot}</strong></td>
</tr>
</tbody>
</table>
<p style="color: #555;">Thanks,</p>
</div>
</div>'
    ),
    array(
        'email_key' => 'order_item_created_to_employee',
        'email_subject' => 'New order item created',
        'email_content' => '<div style="font-family: Arial, sans-serif; line-height: 1.5; background-color: #f4f4f4; padding: 20px;">
<div style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
<h2 style="color: #333;">Booking Confirmation</h2>
<p style="color: #555;">Dear <strong>{name}</strong>,</p>
<p style="color: #555;">You have just been booked in this booking <strong>{BookingId}</strong>. Here are the details:</p>
<h3 style="color: #333;">Booking Details:</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
<tbody>
<tr>
<th style="border: 1px solid #ddd; padding: 8px; background-color: #f2f2f2;">Field</th>
<th style="border: 1px solid #ddd; padding: 8px; background-color: #f2f2f2;">Details</th>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 8px;">Timeslot</td>
<td style="border: 1px solid #ddd; padding: 8px;"><strong>{timeslot}</strong></td>
</tr>
</tbody>
</table>
<p style="color: #555;">Thanks,</p>
</div>
</div>'
    ),
    array(
        'email_key' => 'new_free_slot',
        'email_subject' => 'New Free Slot',
        'email_content' => '<p>A new free slot is available for {service}, {employee} @ {datetime}. Please, visit the link below to purchase the appointment you requested. Notice there could be other customers interested in your same service. Please, try to book it as fast as you can.</p>
<p>Booking link {booking_url}</p>
<p>Unsubscribe link {unsub_url}</p>'
    ),
    array(
        'email_key' => 'confirm_booking_from_customer',
        'email_subject' => 'Please confirm your booking',
        'email_content' => '<div style="font-family: Arial, sans-serif; line-height: 1.5; background-color: #f4f4f4; padding: 20px;">
<div style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
<h2 style="color: #333;">Booking Request Confirmation</h2>
<p style="color: #555;">Dear <strong>{Name}</strong>,</p>
<p style="color: #555;">You have just made a booking request. Please confirm your booking by clicking on the link below:</p>
<p style="color: #007bff;"><a style="text-decoration: none; color: #007bff; font-weight: bold;" href="{confirmationlink}">{confirmationlink}</a></p>
<p style="color: #555;">Thanks,</p>
</div>
</div>'
    ),
    array(
        'email_key' => 'renew_confirmation',
        'email_subject' => 'Booking renewal',
        'email_content' => ''
    )
);

