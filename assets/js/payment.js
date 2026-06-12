

            function redirigePag(address, xd){
                if(xd===1 ){
                    localStorage.removeItem("selectedRoom");
                    localStorage.removeItem("availableRooms");
                }
                window.location.href = address;
            }
