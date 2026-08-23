# Velnox [♅]

## Overview
Velnox is a professional-grade, open-source information-gathering tool designed for authorized security research, penetration testing, and system profiling. It safely collects **non-personal, technical metadata** from devices that voluntarily interact with its web interface, focusing on hardware configuration, software environment, and network characteristics.

> **Geolocation Disclaimer:** Velnox **does not** collect, store, or transmit GPS coordinates, location data, or geolocation information. All data is anonymized and limited to device/browser/system attributes.

## Core Functionality
- **Hardware Profiling**: Identifies device model (e.g., smartphone, desktop), CPU core count, and screen resolution
- **Software Environment Analysis**: Retrieves OS version, full user-agent string, and installed components
- **Network Identification**: Captures public IP address and ISP name
- **Browser Fingerprinting**: Records browser name and version

## Use Cases
- Authorized penetration testing
- Legitimate system audits
- Educational demonstrations of client-side data collection
- Research on device/browser fingerprinting

## Installation & Setup
```bash
# Requirements (Debian/Ubuntu-based)
apt-get update && apt-get install -y php unzip wget

# Deployment
cd velnox
chmod +x velnox.sh
./velnox.sh  # Launches embedded PHP server on port 8080 by default
```

## Operation
1. **Launch** the tool: `./velnox.sh`
2. **Access** the interface at `http://localhost:8080`
3. **Interact** with the Assistant UI (no manual location activation required)
4. **Collect** data from generated `data.txt` and `saved.ip.txt` files

## Technical Output
| Data Category       | Collected Information                          |
|---------------------|-----------------------------------------------|
| **Device**          | Model, CPU cores, screen dimensions           |
| **OS Profile**      | Distro, version, kernel details               |
| **Network**         | Public IP, ISP name                           |
| **Browser**         | Type, version, user-agent string             |

**No geolocation data, GPS coordinates, or IP geolocation is collected or stored.**

## Legal & Ethical Compliance
- **Authorized Use Only**: Velnox must be used with explicit written consent from the system owner
- **No PII Collection**: Designed to avoid gathering personally identifiable information
- **Audit Trail**: All data collection activities are logged in terminal output
- **Scope Limitation**: Not intended for law enforcement surveillance or covert monitoring

> **Educational Disclaimer:** This tool is provided solely for cybersecurity education, research, and authorized penetration testing. The developers and contributors assume no liability for misuse, misappropriation, or legal consequences resulting from unauthorized use. Users are solely responsible for ensuring compliance with all applicable laws and regulations.

## Project Details

| Attribute         | Value                                                        |
|-------------------|--------------------------------------------------------------|
| **Tool Name**     | Velnox [♅]                                                    |
| **Version**       | 0.2                                                          |
| **Author**        | ANZOX                                                         |
| **License**       | GNU General Public License v3.0 (GPL-3.0)                    |
| **Language**      | Bash, PHP, JavaScript, HTML/CSS                              |
| **Requirements**  | PHP >= 7.x, wget (for cloudflared tunnel download)           |
| **Tunneling**     | Cloudflared (auto-downloaded) or localhost:8080              |
| **Platform**      | Linux (Debian/Ubuntu), Android (Termux)                      |
| **Output Files**  | `data.txt`, `saved.ip.txt`, `targetreport.txt`               |
| **Repository**    | Velnox official release                                      |

### Credits
- **Developed & Maintained by**: ANZOX
- **Licensed under**: GPL-3.0 — see [LICENSE](LICENSE)

**Note:** Always consult local laws before conducting security testing. Improper use may violate privacy statutes or computer misuse acts.
