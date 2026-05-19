#include <TM1637Display.h>

#define CLK 3
#define DIO 4
#define BUTTON 2
#define LED_PIN 6
#define BUZZER 7

TM1637Display display(CLK, DIO);

int currentOrderId = 0;
int lastOrderId = -1;
bool lastState = HIGH;

void setup() {
  Serial.begin(9600);  // Match the Python script baud rate
  
  pinMode(BUTTON, INPUT_PULLUP);
  pinMode(LED_PIN, OUTPUT);
  pinMode(BUZZER, OUTPUT);
  
  display.setBrightness(7);
  display.showNumberDec(0);
  
  Serial.println("Arduino Ready!");
}

void loop() {
  // Check if data is available from serial
  if (Serial.available() > 0) {
    String data = Serial.readStringUntil('\n');
    data.trim();
    
    Serial.print("Raw data received: '");
    Serial.print(data);
    Serial.println("'");
    
    if (data == "COMPLETE") {
      Serial.println("Order Completed!");
      for (int i = 0; i < 3; i++) {
        digitalWrite(LED_PIN, HIGH);
        tone(BUZZER, 1200, 100);
        delay(150);
        digitalWrite(LED_PIN, LOW);
        delay(150);
      }
      display.showNumberDec(8888);
      delay(500);
      display.showNumberDec(currentOrderId);
    } else if (data.length() > 0) {
      int newOrderId = data.toInt();
      Serial.print("Parsed order ID: ");
      Serial.println(newOrderId);
      
      if (newOrderId > 0) {
        currentOrderId = newOrderId;
        display.showNumberDec(currentOrderId);
        lastOrderId = currentOrderId;
        
        Serial.println("Displaying Order: " + String(currentOrderId));
        
        // Feedback
        digitalWrite(LED_PIN, HIGH);
        delay(100);
        digitalWrite(LED_PIN, LOW);
        tone(BUZZER, 1000, 100);
      }
    }
  }
  
  // Manual refresh button
  bool currentState = digitalRead(BUTTON);
  
  if (lastState == HIGH && currentState == LOW) {
    delay(50);
    Serial.println("REFRESH");
    
    // Immediate feedback
    digitalWrite(LED_PIN, HIGH);
    delay(100);
    digitalWrite(LED_PIN, LOW);
    tone(BUZZER, 1000, 100);
    
    lastState = LOW;
  } else if (currentState == HIGH) {
    lastState = HIGH;
  }
  
  delay(100);
}
