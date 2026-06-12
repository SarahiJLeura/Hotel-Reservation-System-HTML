<?php

require_once "database.php";

class CAD {
    public $con;

    public function __construct() {
        $this->con = new Conexion();
    }

    public function userExists($email) {
        $conn = $this->con->conectar();
        $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetchColumn() > 0;
    }

    public function agregaUsuario($name, $email, $birth, $country, $phone, $password) {
        $conn = $this->con->conectar();
        $query = $conn->prepare("INSERT INTO users (
            name, email, birthdate, country, phone, password
        ) VALUES (?, ?, ?, ?, ?, ?)");

        return $query->execute([$name, $email, $birth, $country, $phone, $password]);
    }

    public function agregaHabitacion($price, $size, $capacity, $beds, $baths, $floor, $number, $description, $status, $type) {
        $conn = $this->con->conectar();
        $query = $conn->prepare("INSERT INTO rooms 
        (price, size, capacity, beds, baths, floor, number, description, status, type) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");


        if ($query->execute([$price, $size, $capacity, $beds, $baths, $floor, $number, $description, $status, $type])) {
            return $conn->lastInsertId(); // Devuelve el ID generado
        } else {
            return false;
        }
    }

    public function updateRoom($price, $size, $capacity, $beds, $baths, $floor, $number, $description, $status, $type, $id) {
        $conn = $this->con->conectar();
        $sql = "UPDATE rooms SET price = ?, size = ?, capacity = ?, beds = ?, baths= ?, floor = ?, number =?, description= ?, status = ?, type = ? WHERE id = ?";
        $query = $conn->prepare($sql);
        $success = $query->execute([$price, $size, $capacity, $beds, $baths, $floor, $number, $description, $status, $type, $id]);
        return $success;
    }
    

    public function removeRoom($id_room){
        $conn = $this->con->conectar();
        $sql = "DELETE FROM rooms WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id_room, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function removePhotosRoom($id_room){
        $conn = $this->con->conectar();
        $sql = "DELETE FROM room_images WHERE room_id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id_room, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function showDatosUser($id_user){
        $conn = $this->con->conectar();

        $sql = "SELECT name, birthdate, phone, photo FROM users WHERE id = :id_user";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(":id_user", $id_user, PDO::PARAM_INT);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user;
    }

    public function getRoom($id_room){
        $conn = $this->con->conectar();

        $sql = "SELECT * FROM rooms WHERE id = :id_room";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(":id_room", $id_room, PDO::PARAM_INT);
        $stmt->execute();
        $room = $stmt->fetch(PDO::FETCH_ASSOC);
        return $room;
    }

    public function updateUsuario($id_user, $name, $datebirth, $phone, $foto = null){
        $conn = $this->con->conectar();

        if ($foto !== null) {
            $sql = "UPDATE users SET name = ?, birthdate = ?, phone = ?, photo = ? WHERE id = ?";
            $query = $conn->prepare($sql);
            $query->execute([$name, $datebirth, $phone, $foto, $id_user]);
        } else {
            $sql = "UPDATE users SET name = ?, birthdate = ?, phone = ? WHERE id = ?";
            $query = $conn->prepare($sql);
            $query->execute([$name, $datebirth, $phone, $id_user]);
        }

        // Usamos la función existente para obtener los datos actualizados
        return $this->showDatosUser($id_user);
    }

    public function getBookingByIdAndUser($id_booking, $id_user) {
        $conn = $this->con->conectar();
        $stmt = $conn->prepare("SELECT b.*, r.type as room_type, r.id as room_id, r.price 
                                FROM booking_history b
                                JOIN rooms r ON b.id_room = r.id
                                WHERE b.id = ? AND b.id_user = ?");
        $stmt->execute([$id_booking, $id_user]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function isRoomAvailableForEdit($room_id, $check_in, $check_out, $excludeBookingId) {
        $conn = $this->con->conectar();
        $stmt = $conn->prepare("SELECT COUNT(*) FROM booking_history 
                                WHERE id_room = ? 
                                AND id != ? 
                                AND (
                                    (check_in <= ? AND check_out > ?) OR
                                    (check_in < ? AND check_out >= ?) OR
                                    (check_in >= ? AND check_out <= ?)
                                )");
        $stmt->execute([
            $room_id, $excludeBookingId,
            $check_in, $check_in,
            $check_out, $check_out,
            $check_in, $check_out
        ]);
        $count = $stmt->fetchColumn();
        return $count == 0;
    }

    public function updateBooking($id_booking, $check_in, $check_out, $adults, $children, $rooms) {
        $conn = $this->con->conectar();
        $stmt = $conn->prepare("UPDATE booking_history SET 
                                check_in = ?, check_out = ?, adults = ?, children = ?, rooms = ?
                                WHERE id = ?");
        return $stmt->execute([$check_in, $check_out, $adults, $children, $rooms, $id_booking]);
    }


    public function getRoomImages($id_room) {
        $conn = $this->con->conectar();
        $sql = "SELECT image_data FROM room_images WHERE room_id = :id_room";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(":id_room", $id_room, PDO::PARAM_INT);
        $stmt->execute();
        $images = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $images;
    }

    public function deleteBooking($bookingId) {
        $conn = $this->con->conectar();
        $stmt = $conn->prepare("DELETE FROM booking_history WHERE id = ?");
        return $stmt->execute([$bookingId]);
    }

    public function countRoomImages($id_room) {
        $conn = $this->con->conectar();
        $sql = "SELECT COUNT(*) as total FROM room_images WHERE room_id = :id_room";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(":id_room", $id_room, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    public function verifyPassword($id_user, $pass){
        $conn = $this->con->conectar();
        $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$id_user]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return password_verify($pass, $user['password']);
    }

    public function updatePassword($id_user, $pass){
        $conn = $this->con->conectar();
        $sql = "UPDATE users SET password  = ? WHERE id = ?";
        $query = $conn->prepare($sql);
        return $query->execute([$pass, $id_user]);
    }

    public function checkAvailability($minCapacityPerRoom, $checkIn, $checkOut, $roomsRequested){
        $conn = $this->con->conectar();

        $sql = "
            SELECT * FROM rooms r
            WHERE r.status = 'available'
            AND r.capacity >= :minCapacity
            AND NOT EXISTS (
                SELECT 1 FROM booking_history b
                WHERE b.id_room = r.id
                AND NOT (
                    b.check_out <= :checkIn OR b.check_in >= :checkOut
                )
            )
            LIMIT :limitRooms
        ";

        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':minCapacity', $minCapacityPerRoom, PDO::PARAM_INT);
        $stmt->bindValue(':checkIn', $checkIn);
        $stmt->bindValue(':checkOut', $checkOut);
        $stmt->bindValue(':limitRooms', $roomsRequested, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function bookRoom($id_user, $id_room, $checkIn,$checkOut, $adults, $children, $rooms){
        $conn = $this->con->conectar();
        $sql = "INSERT INTO booking_history (id_user, id_room, check_in, check_out, adults, children, rooms)
        VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $succes1 =$stmt->execute([$id_user, $id_room, $checkIn,$checkOut, $adults, $children, $rooms]);
        return $succes1;
    }

    public function saveMessage($sender, $receiver, $asunto, $message){
        $conn = $this->con->conectar();
        $sql = "INSERT INTO messages(sender, receiver, asunto, message) VALUES(?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        return $stmt->execute([$sender, $receiver, $asunto, $message]);
    }

    // Último mes
    public function getUserBookingsLastMonth($userId) {
        return $this->getUserBookingsByInterval($userId, '1 MONTH');
    }

    // Última semana
    public function getUserBookingsLastWeek($userId) {
        return $this->getUserBookingsByInterval($userId, '1 WEEK');
    }

    // Último día
    public function getUserBookingsLastDay($userId) {
        return $this->getUserBookingsByInterval($userId, '1 DAY');
    }

// Función privada para evitar repetir código
    private function getUserBookingsByInterval($userId, $interval) {
        $conn = $this->con->conectar();

        $sql = "SELECT bh.*, 
                    r.type AS room_type, 
                    r.price, 
                    r.number, 
                    r.floor
                FROM booking_history bh
                INNER JOIN rooms r ON bh.id_room = r.id
                WHERE bh.id_user = ?
                AND bh.booked_at >= DATE_SUB(NOW(), INTERVAL $interval)
                ORDER BY bh.booked_at DESC";

        $stmt = $conn->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllBookings($year = null, $month = null) {
        $conn = $this->con->conectar();

        $sql = "SELECT 
                    b.*, 
                    u.email, 
                    r.* 
                FROM booking_history b 
                INNER JOIN rooms r ON b.id_room = r.id
                INNER JOIN users u ON b.id_user = u.id
                WHERE 1=1";

        // Filtros opcionales
        if ($year !== null) {
            $sql .= " AND YEAR(b.booked_at) = :year";
        }
        if ($month !== null) {
            $sql .= " AND MONTH(b.booked_at) = :month";
        }

        $sql .= " ORDER BY b.booked_at DESC";

        $stmt = $conn->prepare($sql);

        // Enlaza parámetros si se proporcionaron
        if ($year !== null) {
            $stmt->bindValue(':year', $year, PDO::PARAM_INT);
        }
        if ($month !== null) {
            $stmt->bindValue(':month', $month, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAvailableRooms($checkIn = null, $checkOut = null) {
        $conn = $this->con->conectar();

        if ($checkIn && $checkOut) {
            $sql = "SELECT r.*, ri.image_data 
                FROM rooms r
                LEFT JOIN (
                    SELECT room_id, image_data
                    FROM room_images
                    GROUP BY room_id
                ) ri ON r.id = ri.room_id
                WHERE r.id NOT IN (
                    SELECT id_room FROM booking_history 
                    WHERE NOT (check_out <= :checkIn OR check_in >= :checkOut)
                )";

            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':checkIn', $checkIn);
            $stmt->bindParam(':checkOut', $checkOut);
        } else {
            // Si no se dan fechas, muestra todas las habitaciones disponibles sin reservas actuales
            $sql = "SELECT r.*, ri.image_data 
                FROM rooms r
                LEFT JOIN (
                    SELECT room_id, image_data
                    FROM room_images
                    GROUP BY room_id
                ) ri ON r.id = ri.room_id
                WHERE r.id NOT IN (
                    SELECT id_room FROM booking_history 
                    WHERE check_out >= CURDATE()
                )";
            $stmt = $conn->prepare($sql);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function checkAvailability2($minCapacityPerRoom, $checkIn, $checkOut, $roomsRequested) {
        $conn = $this->con->conectar();

        $sql = "SELECT r.*, ri.image_data 
            FROM rooms r
            LEFT JOIN (
                SELECT room_id, MIN(id) as min_image_id, image_data
                FROM room_images
                GROUP BY room_id
            ) ri ON r.id = ri.room_id
            WHERE r.status = 'available'
            AND r.capacity >= :minCapacity
            AND NOT EXISTS (
                SELECT 1 FROM booking_history b
                WHERE b.id_room = r.id
                AND NOT (
                    b.check_out <= :checkIn OR b.check_in >= :checkOut
                )
            )
            LIMIT :limitRooms
        ";

        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':minCapacity', $minCapacityPerRoom, PDO::PARAM_INT);
        $stmt->bindValue(':checkIn', $checkIn);
        $stmt->bindValue(':checkOut', $checkOut);
        $stmt->bindValue(':limitRooms', $roomsRequested, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRoomById($roomId) {
        $conn = $this->con->conectar();
        $sql = "SELECT r.*, ri.image_data 
                FROM rooms r
                LEFT JOIN (
                    SELECT room_id, image_data 
                    FROM room_images 
                    GROUP BY room_id
                ) ri ON r.id = ri.room_id
                WHERE r.id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$roomId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function addCard($id_user, $card, $cardholder, $expiry, $cvv){
        $conn = $this->con->conectar();
        $sql = "INSERT INTO cards (id_user, number, card_holder, expiration, cvv) VALUES(?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        return $stmt->execute([$id_user, $card, $cardholder, $expiry, $cvv]);
    }

    public function getCards($id_user){
        $conn = $this->con->conectar();
        $sql = "SELECT number FROM cards WHERE id_user = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$id_user]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMessagesSended($email_user){
        $conn = $this->con->conectar();
        $sql = "SELECT id, sender, receiver, asunto, message, status, type, is_starred, DATE(sended_at) as sended_date FROM messages 
                WHERE sender = ? 
                AND type != 'trash' 
                ORDER BY sended_at DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$email_user]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMessagesReceived($email_user){
        $conn = $this->con->conectar();
        $sql = "SELECT id, sender, receiver, asunto, message, status, type, DATE(sended_at) as sended_date FROM messages 
        WHERE receiver = ?
        AND type != 'trash'
        ORDER BY sended_at DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$email_user]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMessagesStar($email_user){
        $conn = $this->con->conectar();
        $sql = "SELECT id, sender, receiver, asunto, message, status, type, is_starred, DATE(sended_at) as sended_date FROM messages 
                WHERE (receiver = ? OR sender = ?) 
                AND type = 'starred'
                ORDER BY sended_at DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$email_user, $email_user]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteOldTrashMessages() {
        $conn = $this->con->conectar();
        $sql = "DELETE FROM messages 
                WHERE type = 'trash' 
                AND sended_at < DATE_SUB(NOW(), INTERVAL 30 DAY)";
        $stmt = $conn->prepare($sql);
        return $stmt->execute(); // Devuelve true si se ejecutó correctamente
    }

    public function getMessagesTrash($email_user){
        $this->deleteOldTrashMessages();

        $conn = $this->con->conectar();
        $sql = "SELECT id, sender, receiver, asunto, message, status, type, DATE(sended_at) as sended_date FROM messages 
        WHERE (receiver = ? OR sender = ?) 
        AND type = 'trash'
        ORDER BY sended_at DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$email_user, $email_user]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateMessageType($id, $type) {
        $conn = $this->con->conectar();
        $stmt = $conn->prepare("UPDATE messages SET type = ? WHERE id = ?");
        return $stmt->execute([$type, $id]);
    }

    public function deleteMessage($id) {
        $conn = $this->con->conectar();
        $stmt = $conn->prepare("DELETE FROM messages WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getLastError(): array {
        return $this->con->conectar()->errorInfo();
    }
}
?>