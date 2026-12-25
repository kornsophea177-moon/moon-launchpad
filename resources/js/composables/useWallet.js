import { ref, computed } from 'vue';
import axios from 'axios';
import { useToast } from './useToast';

const address = ref(null);
const chainId = ref(null);
const isConnecting = ref(false);
const walletMode = ref('none'); // 'metamask' | 'demo' | 'none'
const modalOpen = ref(false);
let listenersAttached = false;

function hasEthereum() {
    return typeof window !== 'undefined' && Boolean(window.ethereum);
}

function attachListeners() {
    if (listenersAttached || !hasEthereum()) return;
    listenersAttached = true;

    window.ethereum.on?.('accountsChanged', (accounts) => {
        if (!accounts || accounts.length === 0) {
            address.value = null;
            walletMode.value = 'none';
        } else {
            address.value = accounts[0];
            walletMode.value = 'metamask';
        }
    });

    window.ethereum.on?.('chainChanged', (hexChainId) => {
        chainId.value = parseInt(hexChainId, 16);
    });
}

export function useWallet() {
    const toast = useToast();

    const isConnected = computed(() => Boolean(address.value));
    const hasMetaMask = computed(() => hasEthereum());

    async function hydrateFromUser(userWallet) {
        if (userWallet && !address.value) {
            address.value = userWallet;
            walletMode.value = hasEthereum() ? 'metamask' : 'demo';
        }
        if (hasEthereum()) {
            attachListeners();
            try {
                const accounts = await window.ethereum.request({ method: 'eth_accounts' });
                if (accounts?.length) {
                    address.value = accounts[0];
                    walletMode.value = 'metamask';
                    const hexId = await window.ethereum.request({ method: 'eth_chainId' });
                    chainId.value = parseInt(hexId, 16);
                }
            } catch {
                // Silent ignore when wallet is locked
            }
        }
    }

    async function syncWithServer(addr) {
        try {
            await axios.post('/wallet/connect', { wallet_address: addr });
        } catch (err) {
            if (err.response?.data?.message) {
                toast.error(err.response.data.message);
            }
        }
    }

    async function connectMetaMask() {
        if (!hasEthereum()) {
            toast.info('MetaMask not detected. You can use a simulated Demo Wallet instead.');
            return false;
        }
        isConnecting.value = true;
        try {
            attachListeners();
            const accounts = await window.ethereum.request({ method: 'eth_requestAccounts' });
            if (!accounts?.length) {
                toast.error('No wallet account was selected.');
                return false;
            }
            const hexId = await window.ethereum.request({ method: 'eth_chainId' });
            address.value = accounts[0];
            chainId.value = parseInt(hexId, 16);
            walletMode.value = 'metamask';
            await syncWithServer(address.value);
            modalOpen.value = false;
            toast.success('MetaMask wallet connected!');
            return true;
        } catch (err) {
            toast.error(err?.message || 'Wallet connection was rejected.');
            return false;
        } finally {
            isConnecting.value = false;
        }
    }

    async function connectDemoWallet() {
        const randomHex = Array.from(crypto.getRandomValues(new Uint8Array(20)))
            .map((b) => b.toString(16).padStart(2, '0'))
            .join('');
        const demoAddr = `0x${randomHex}`;
        address.value = demoAddr;
        chainId.value = 11155111; // Sepolia testnet
        walletMode.value = 'demo';
        await syncWithServer(demoAddr);
        modalOpen.value = false;
        toast.success('Demo wallet connected (sandbox mode).');
        return true;
    }

    async function switchChain(targetChain) {
        if (!targetChain) return false;
        if (!hasEthereum() || walletMode.value !== 'metamask') {
            chainId.value = targetChain.chain_id;
            toast.info(`Switched active network preview to ${targetChain.name}.`);
            return true;
        }

        const hexChainId = `0x${Number(targetChain.chain_id).toString(16)}`;
        try {
            await window.ethereum.request({
                method: 'wallet_switchEthereumChain',
                params: [{ chainId: hexChainId }],
            });
            chainId.value = targetChain.chain_id;
            toast.success(`Switched MetaMask to ${targetChain.name}`);
            return true;
        } catch (switchErr) {
            if (switchErr.code === 4902) {
                try {
                    await window.ethereum.request({
                        method: 'wallet_addEthereumChain',
                        params: [
                            {
                                chainId: hexChainId,
                                chainName: targetChain.name,
                                nativeCurrency: {
                                    name: targetChain.symbol,
                                    symbol: targetChain.symbol,
                                    decimals: 18,
                                },
                                rpcUrls: [targetChain.rpc_url],
                                blockExplorerUrls: [targetChain.explorer_url],
                            },
                        ],
                    });
                    chainId.value = targetChain.chain_id;
                    return true;
                } catch (addErr) {
                    toast.error(addErr?.message || 'Unable to add network to MetaMask.');
                    return false;
                }
            }
            toast.error(switchErr?.message || 'Failed to switch network.');
            return false;
        }
    }

    async function disconnect() {
        address.value = null;
        chainId.value = null;
        walletMode.value = 'none';
        try {
            await axios.post('/wallet/disconnect');
        } catch {
            // ignore
        }
        toast.info('Wallet disconnected.');
    }

    return {
        address,
        chainId,
        isConnected,
        isConnecting,
        walletMode,
        hasMetaMask,
        modalOpen,
        hydrateFromUser,
        connectMetaMask,
        connectDemoWallet,
        switchChain,
        disconnect,
        openModal: () => { modalOpen.value = true; },
        closeModal: () => { modalOpen.value = false; },
    };
}
