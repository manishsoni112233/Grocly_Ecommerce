import serial
import requests
import time
import sys
import urllib3

# Disable SSL warnings for local development
urllib3.disable_warnings(urllib3.exceptions.InsecureRequestWarning)

# Configuration
ARDUINO_PORT = "COM4"  # Change this! Find your Arduino port in Device Manager
BAUD_RATE = 9600
LARAVEL_API = "https://grocly_app.test/api/arduino/pending-orders"
LARAVEL_COMPLETE = "https://grocly_app.test/api/arduino/complete-order"
UPDATE_INTERVAL = 1  # Check every 1 second instead of 60

def find_arduino_port():
    """Help user find Arduino port"""
    print("Available COM ports:")
    print("  Check Device Manager -> Ports (COM & LPT)")
    print("  Look for 'Arduino UNO (COMX)'")
    return input("Enter COM port (e.g., COM3): ")

def fetch_pending_orders():
    """Fetch pending orders from Laravel API"""
    try:
        response = requests.get(LARAVEL_API, timeout=5, verify=False)
        response.raise_for_status()
        data = response.json()
        return data.get('pending_orders', [])
    except Exception as e:
        print(f"Error fetching orders: {e}")
        return []

def send_to_arduino(ser, order_id):
    """Send order ID to Arduino via serial"""
    try:
        ser.write(f"{order_id}\n".encode())
        print(f"Sent to Arduino: {order_id}")
    except Exception as e:
        print(f"Error sending to Arduino: {e}")

def complete_order(order_id):
    """Mark an order as Completed via Laravel API"""
    try:
        r = requests.post(LARAVEL_COMPLETE, json={"order_id": order_id}, timeout=5, verify=False)
        if r.status_code == 400:
            print(f"[!] {r.json().get('error', 'Cannot complete order')}")
            return False
        r.raise_for_status()
        print(f"[✓] Order #{order_id} marked as COMPLETED")
        return True
    except Exception as e:
        print(f"[!] Failed to complete order #{order_id}: {e}")
        return False

def main():
    port = ARDUINO_PORT
    
    print(f"Connecting to Arduino on {port}...")
    
    try:
        ser = serial.Serial(port, BAUD_RATE, timeout=1)
        time.sleep(2)  # Wait for Arduino to initialize
        print(f"Connected! Listening for orders...\n")
    except Exception as e:
        print(f"Failed to connect: {e}")
        port = find_arduino_port()
        ser = serial.Serial(port, BAUD_RATE, timeout=1)
        time.sleep(2)
    
    current_orders = []
    last_order_index = 0
    button_processed = False
    
    try:
        while True:
            # Check for button presses from Arduino
            while ser.in_waiting:
                try:
                    line = ser.readline().decode().strip()
                    print(f"[DEBUG] Received: {line}")
                    
                    if "REFRESH" in line and not button_processed:
                        button_processed = True
                        
                        # Complete the currently displayed order
                        if current_orders:
                            current_id = current_orders[last_order_index]
                            print(f"Button pressed - completing order #{current_id}...")
                            if complete_order(current_id):
                                try:
                                    ser.write(b"COMPLETE\n")
                                except Exception:
                                    pass
                        
                        # Refresh pending orders from server
                        orders = fetch_pending_orders()
                        if orders:
                            current_orders = orders
                            last_order_index = 0
                            order_id = current_orders[0]
                            send_to_arduino(ser, order_id)
                            print(f"Now showing next pending order: #{order_id}")
                        else:
                            current_orders = []
                            last_order_index = 0
                            print("No more pending orders.")
                            try:
                                ser.write(b"NONE\n")
                            except Exception:
                                pass
                except Exception as e:
                    print(f"Serial read error: {e}")
            
            button_processed = False  # Reset for next button press
            
            # Fetch orders periodically (check for new orders)
            try:
                orders = fetch_pending_orders()
                
                if orders and orders != current_orders:
                    print(f"\nNew Pending Orders: {orders}")
                    current_orders = orders
                    last_order_index = 0  # Reset to first order
                    
                    # Send first order
                    if current_orders:
                        order_id = current_orders[0]
                        send_to_arduino(ser, order_id)
                
            except Exception as e:
                print(f"Error: {e}")
            
            time.sleep(UPDATE_INTERVAL)
    
    except KeyboardInterrupt:
        print("\nStopping...")
    finally:
        ser.close()
        print("Disconnected.")

if __name__ == "__main__":
    main()
