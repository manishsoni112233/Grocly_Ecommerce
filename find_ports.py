import serial.tools.list_ports

print("Available COM Ports:")
print("=" * 50)

ports = serial.tools.list_ports.comports()

if not ports:
    print("No COM ports found!")
else:
    for port in ports:
        print(f"Port: {port.device}")
        print(f"  Description: {port.description}")
        print(f"  Serial Number: {port.serial_number}")
        print()

print("=" * 50)
print("\nSteps:")
print("1. Make sure Arduino is connected via USB")
print("2. Make sure Arduino IDE is CLOSED")
print("3. Run this script again")
print("4. Copy the COM port and update arduino_order_display.py")
