<?php

namespace App\Services;

use App\Models\Token;

class SolidityGeneratorService
{
    public function generate(Token|array $token): string
    {
        $get = fn (string $key, mixed $default = null) => is_array($token)
            ? ($token[$key] ?? $default)
            : ($token->{$key} ?? $default);

        $name = str_replace('"', '', (string) $get('name', 'MoonToken'));
        $symbol = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $get('symbol', 'MOON')) ?: 'MOON');
        $contractName = preg_replace('/[^A-Za-z0-9]/', '', ucwords($name));
        if ($contractName === '' || ctype_digit($contractName[0])) {
            $contractName = 'MoonToken'.$contractName;
        }

        $totalSupply = preg_replace('/[^0-9]/', '', (string) $get('total_supply', '1000000')) ?: '1000000';
        $decimals = (int) $get('decimals', 18);
        $isMintable = (bool) $get('is_mintable', false);
        $isBurnable = (bool) $get('is_burnable', false);
        $isPausable = (bool) $get('is_pausable', false);
        $hasMaxTx = (bool) $get('has_max_tx', false);
        $hasMaxWallet = (bool) $get('has_max_wallet', false);
        $maxTxBps = (int) $get('max_tx_bps', 200);
        $maxWalletBps = (int) $get('max_wallet_bps', 300);
        $buyTaxBps = (int) $get('buy_tax_bps', 0);
        $sellTaxBps = (int) $get('sell_tax_bps', 0);
        $hasTax = ($buyTaxBps > 0 || $sellTaxBps > 0);
        $marketingWallet = (string) ($get('marketing_wallet') ?: '0x0000000000000000000000000000000000000000');

        $imports = [
            'import "@openzeppelin/contracts/token/ERC20/ERC20.sol";',
        ];
        $inheritance = ['ERC20'];

        if ($isBurnable) {
            $imports[] = 'import "@openzeppelin/contracts/token/ERC20/extensions/ERC20Burnable.sol";';
            $inheritance[] = 'ERC20Burnable';
        }
        if ($isPausable) {
            $imports[] = 'import "@openzeppelin/contracts/utils/Pausable.sol";';
            $inheritance[] = 'Pausable';
        }

        $needsOwnable = $isMintable || $isPausable || $hasMaxTx || $hasMaxWallet || $hasTax;
        if ($needsOwnable) {
            $imports[] = 'import "@openzeppelin/contracts/access/Ownable.sol";';
            $inheritance[] = 'Ownable';
        }

        $lines = [];
        $lines[] = '// SPDX-License-Identifier: MIT';
        $lines[] = 'pragma solidity ^0.8.20;';
        $lines[] = '';
        $lines[] = implode("\n", $imports);
        $lines[] = '';
        $lines[] = '/**';
        $lines[] = " * @title {$name} ({$symbol})";
        $lines[] = ' * @notice Generated with Moon Launchpad (OpenZeppelin v5 compatible).';
        $lines[] = ' * @dev Review and audit before deploying to mainnet with real value.';
        $lines[] = ' */';
        $lines[] = "contract {$contractName} is ".implode(', ', $inheritance).' {';
        $lines[] = "    uint8 private immutable _customDecimals = {$decimals};";
        $lines[] = "    uint256 public constant INITIAL_SUPPLY = {$totalSupply} * 10 ** {$decimals};";

        if ($hasMaxTx) {
            $lines[] = "    uint256 public maxTxAmount = (INITIAL_SUPPLY * {$maxTxBps}) / 10_000;";
        }
        if ($hasMaxWallet) {
            $lines[] = "    uint256 public maxWalletAmount = (INITIAL_SUPPLY * {$maxWalletBps}) / 10_000;";
        }
        if ($hasTax) {
            $lines[] = "    uint256 public buyTaxBps = {$buyTaxBps};";
            $lines[] = "    uint256 public sellTaxBps = {$sellTaxBps};";
            $lines[] = "    address public marketingWallet = {$marketingWallet};";
            $lines[] = '    mapping(address => bool) public isExcludedFromFee;';
            $lines[] = '    mapping(address => bool) public isAutomatedMarketMakerPair;';
        }
        if ($hasMaxTx || $hasMaxWallet) {
            $lines[] = '    mapping(address => bool) public isExcludedFromLimit;';
        }

        $lines[] = '';
        $constructorSig = $needsOwnable
            ? '    constructor(address initialOwner) ERC20("'.$name.'", "'.$symbol.'") Ownable(initialOwner) {'
            : '    constructor() ERC20("'.$name.'", "'.$symbol.'") {';
        $lines[] = $constructorSig;

        if ($needsOwnable) {
            $lines[] = '        _mint(initialOwner, INITIAL_SUPPLY);';
            if ($hasTax) {
                $lines[] = '        isExcludedFromFee[initialOwner] = true;';
                $lines[] = '        isExcludedFromFee[address(this)] = true;';
                $lines[] = '        if (marketingWallet == address(0)) {';
                $lines[] = '            marketingWallet = initialOwner;';
                $lines[] = '        }';
            }
            if ($hasMaxTx || $hasMaxWallet) {
                $lines[] = '        isExcludedFromLimit[initialOwner] = true;';
                $lines[] = '        isExcludedFromLimit[address(this)] = true;';
            }
        } else {
            $lines[] = '        _mint(msg.sender, INITIAL_SUPPLY);';
        }
        $lines[] = '    }';
        $lines[] = '';
        $lines[] = '    function decimals() public view virtual override returns (uint8) {';
        $lines[] = '        return _customDecimals;';
        $lines[] = '    }';

        if ($isMintable) {
            $lines[] = '';
            $lines[] = '    function mint(address to, uint256 amount) external onlyOwner {';
            $lines[] = '        _mint(to, amount);';
            $lines[] = '    }';
        }

        if ($isPausable) {
            $lines[] = '';
            $lines[] = '    function pause() external onlyOwner {';
            $lines[] = '        _pause();';
            $lines[] = '    }';
            $lines[] = '';
            $lines[] = '    function unpause() external onlyOwner {';
            $lines[] = '        _unpause();';
            $lines[] = '    }';
        }

        if ($hasTax) {
            $lines[] = '';
            $lines[] = '    function setTaxes(uint256 _buyTaxBps, uint256 _sellTaxBps) external onlyOwner {';
            $lines[] = '        require(_buyTaxBps <= 1000 && _sellTaxBps <= 1000, "Tax capped at 10%");';
            $lines[] = '        buyTaxBps = _buyTaxBps;';
            $lines[] = '        sellTaxBps = _sellTaxBps;';
            $lines[] = '    }';
            $lines[] = '';
            $lines[] = '    function setMarketingWallet(address _wallet) external onlyOwner {';
            $lines[] = '        require(_wallet != address(0), "Zero address");';
            $lines[] = '        marketingWallet = _wallet;';
            $lines[] = '    }';
            $lines[] = '';
            $lines[] = '    function setAmmPair(address pair, bool value) external onlyOwner {';
            $lines[] = '        isAutomatedMarketMakerPair[pair] = value;';
            $lines[] = '    }';
            $lines[] = '';
            $lines[] = '    function setExcludedFromFee(address account, bool excluded) external onlyOwner {';
            $lines[] = '        isExcludedFromFee[account] = excluded;';
            $lines[] = '    }';
        }

        if ($hasMaxTx || $hasMaxWallet) {
            $lines[] = '';
            $lines[] = '    function setExcludedFromLimit(address account, bool excluded) external onlyOwner {';
            $lines[] = '        isExcludedFromLimit[account] = excluded;';
            $lines[] = '    }';
        }

        if ($isPausable || $hasMaxTx || $hasMaxWallet || $hasTax) {
            $lines[] = '';
            $lines[] = '    function _update(address from, address to, uint256 value) internal override {';
            if ($isPausable) {
                $lines[] = '        require(!paused(), "Token transfers are paused");';
            }
            if ($hasMaxTx) {
                $lines[] = '        if (from != address(0) && to != address(0) && !isExcludedFromLimit[from] && !isExcludedFromLimit[to]) {';
                $lines[] = '            require(value <= maxTxAmount, "Exceeds max transaction limit");';
                $lines[] = '        }';
            }
            if ($hasMaxWallet) {
                $lines[] = '        if (to != address(0) && !isExcludedFromLimit[to]) {';
                $lines[] = '            require(balanceOf(to) + value <= maxWalletAmount, "Exceeds max wallet limit");';
                $lines[] = '        }';
            }
            if ($hasTax) {
                $lines[] = '        if (from != address(0) && to != address(0) && !isExcludedFromFee[from] && !isExcludedFromFee[to]) {';
                $lines[] = '            uint256 feeBps = 0;';
                $lines[] = '            if (isAutomatedMarketMakerPair[from]) feeBps = buyTaxBps;';
                $lines[] = '            else if (isAutomatedMarketMakerPair[to]) feeBps = sellTaxBps;';
                $lines[] = '            if (feeBps > 0) {';
                $lines[] = '                uint256 fee = (value * feeBps) / 10_000;';
                $lines[] = '                super._update(from, marketingWallet, fee);';
                $lines[] = '                value -= fee;';
                $lines[] = '            }';
                $lines[] = '        }';
            }
            $lines[] = '        super._update(from, to, value);';
            $lines[] = '    }';
        }

        $lines[] = '}';

        return implode("\n", $lines)."\n";
    }
}
