import serial
import requests
import time
import sys
import json
import urllib3

urllib3.disable_warnings(urllib3.exceptions.InsecureRequestWarning)

ARDUINO_PORT = "COM4"
BAUD_RATE = 9600
LARAVEL_BASE = "https://grocly_app.test/api/arduino"

def connect_arduino():
    try:
        ser = serial.Serial(ARDUINO_PORT, BAUD_RATE, timeout=2)
        time.sleep(2)
        print(f"[OK] Connected to Arduino on {ARDUINO_PORT}")
        return ser
    except Exception as e:
        print(f"[!] Failed to connect to Arduino: {e}")
        print("[!] Display will be skipped but order can still be completed.")
        return None

def send_to_display(ser, order_id):
    if not ser:
        return
    try:
        ser.write(f"{order_id}\n".encode())
        time.sleep(0.5)
        ser.reset_input_buffer()
        print(f"[OK] Order #{order_id} sent to display panel")
    except Exception as e:
        print(f"[!] Display error: {e}")

def flash_complete(ser):
    if not ser:
        return
    try:
        ser.write(b"COMPLETE\n")
    except Exception:
        pass

def fetch_order(order_id):
    try:
        r = requests.get(f"{LARAVEL_BASE}/order/{order_id}", timeout=5, verify=False)
        if r.status_code == 404:
            return None
        r.raise_for_status()
        return r.json()
    except requests.ConnectionError:
        print("[!] Cannot reach Laravel server. Is the app running?")
        return False

def complete_order(order_id):
    try:
        r = requests.post(f"{LARAVEL_BASE}/complete-order", json={"order_id": order_id}, timeout=5, verify=False)
        if r.status_code == 400:
            print(f"[!] {r.json().get('error', 'Cannot complete order')}")
            return False
        r.raise_for_status()
        return True
    except requests.ConnectionError:
        print("[!] Cannot reach Laravel server.")
        return False

def print_order_details(order):
    print()
    print("=" * 56)
    print(f"  ORDER #{order['order_id']}  —  {order['customer_name']}")
    print("=" * 56)
    print(f"  Status:     {order['status']}")
    print(f"  Total:      £{order['total']}")
    if order.get('collection'):
        c = order['collection']
        print(f"  Slot:       {c['day']} @ {c['time']}")
    print("  Items:")
    for i in order.get('items', []):
        print(f"    - {i['product']} × {i['quantity']}  ({i['shop']})")
    print("=" * 56)
    print()

def main():
    print()
    print("  ╔══════════════════════════════════════╗")
    print("  ║      Grocly Order Collection         ║")
    print("  ╚══════════════════════════════════════╝")
    print()

    ser = connect_arduino()

    while True:
        try:
            raw = input("\nEnter Order ID (or 'q' to quit, 'l' to list pending): ").strip()

            if raw.lower() == 'q':
                break

            if raw.lower() == 'l':
                try:
                    r = requests.get(f"{LARAVEL_BASE}/pending-orders", timeout=5, verify=False)
                    r.raise_for_status()
                    ids = r.json().get('pending_orders', [])
                    if ids:
                        print(f"Pending orders: {', '.join(map(str, ids))}")
                    else:
                        print("No pending orders.")
                except Exception as e:
                    print(f"[!] Error fetching list: {e}")
                continue

            if not raw.isdigit():
                print("[!] Please enter a numeric Order ID")
                continue

            order_id = int(raw)

            order = fetch_order(order_id)
            if order is None:
                print("[!] Order not found")
                continue
            if order is False:
                continue

            print_order_details(order)

            if order['status'] != 'Pending':
                print(f"[!] Order is already '{order['status']}' — cannot collect")
                continue

            send_to_display(ser, order_id)

            if ser:
                print("  Waiting for button press to complete order... (Ctrl+C to cancel)")
                while True:
                    if ser.in_waiting:
                        line = ser.readline().decode().strip()
                        print(f"[DEBUG] Received: {line}")
                        if "REFRESH" in line:
                            break
                    time.sleep(0.1)
                print("  Button pressed!")
            else:
                confirm = input("Mark as Completed? (y/n): ").strip().lower()
                if confirm != 'y':
                    print("[-] Cancelled")
                    continue

            if complete_order(order_id):
                flash_complete(ser)
                print(f"[✓] Order #{order_id} marked as COMPLETED")
            else:
                print("[!] Failed to update order status")

        except KeyboardInterrupt:
            print("\nGoodbye.")
            break
        except Exception as e:
            print(f"[!] Error: {e}")

    if ser:
        ser.close()

if __name__ == "__main__":
    main()
