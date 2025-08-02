from selenium import webdriver
from selenium.webdriver.chrome.options import Options

chrome_options = Options()
chrome_options.add_argument("--headless=new")  # Headless mode
chrome_options.add_argument("--window-size=1200x800")
driver = webdriver.Chrome(options=chrome_options)

driver.get("F:/project23-24-part3/crime_hotspot_new/templates/myroute22.html")
driver.save_screenshot("example_screenshot.png")
driver.quit()
print("Screenshot saved!")
