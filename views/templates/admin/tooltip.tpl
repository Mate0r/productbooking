{if $bookings|@count > 0}
<div class="productbooking-tooltip">
    <strong>{$module->l('Booked Products')}:</strong>
    <ul>
        {foreach from=$bookings item=booking}
            <li>{$booking.id_product} - {$booking.booking_date} ({$booking.quantity})</li>
        {/foreach}
    </ul>
</div>
{/if}
