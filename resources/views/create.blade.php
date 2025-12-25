<form action="/events" method="post">
    @csrf
    <label for="event">Event</label>
    <input type="text" name="event" id="event">

    <label for="user_id">User</label>
    <input type="text" name="user_id" id="user_id">

    <label for="properties">Properties</label>
    <textarea name="properties" id="properties" rows="10"></textarea>

    <label for="timestamp">Timestamp</label>
    <input type="datetime" name="timestamp" id="timestamp">

    <input type="submit" value="Submit">
</form>